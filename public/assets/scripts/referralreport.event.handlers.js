    $(document).ready(function(){

            $(".start-datepicker").val('');
            $(".end-datepicker").val('');

            $(".start-datepicker").flatpickr({altInput:!0,altFormat:"F j, Y",dateFormat:"Y-m-d"});
            $(".end-datepicker").flatpickr({altInput:!0,altFormat:"F j, Y",dateFormat:"Y-m-d"});

            $('.select2').select2({
            //  selectOnClose: true,
              /*theme: "classic"*/
            })

            let membership = $('#tbl_referrals').DataTable({
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'member_name' },
                    { data: 'card_name' },
                    { data: 'date_approved' },
                ],
                paging: false,       // disable pagination
                searching: false,    // disable search box
                info: false,         // hide "Showing x of y entries"
                ordering: true,
                order: [[0, "asc"],[3, "asc"]]
            });

            let summary = $('#tbl_monthly_summary').DataTable({
                columns: [
                    { data: 'month', render: function(data) {
                        // Optional: format month to "Aug 2025"
                        const parts = data.split('-');
                        const date = new Date(parts[0], parts[1] - 1);
                        return date.toLocaleString('default', { month: 'short', year: 'numeric' });
                    }},
                    { data: 'total_members' },
                    { data: 'total_points' }
                ],
                paging: false,
                searching: false,
                info: false,
                ordering: true,
                order: [[0, 'desc']]
            });

            function loadReport() {

                var referral_id = $('#refferal_id').val();
                var date_start   = $('.start-datepicker.flatpickr-input').val();
                var date_end   = $('.end-datepicker.flatpickr-input').val();

                $.ajax({
                    url: "load-referral-report",
                    bFilter         : false,
                    bPaginate       : false,
                    bLengthChange   : false,
                    dom            : '<"generate">frtip',
                    oLanguage      : { "sSearch": "Search: ", "sProcessing": "Please wait..." },
                    data: {
                        referral_id: referral_id,
                        start_date: date_start,
                        end_date: date_end
                    },
                    success: function(res) {

                        membership.clear().rows.add(res.data).draw();


                        const summaryData = Object.entries(res.monthly_summary).map(([month, stats]) => ({
                            month: month,
                            total_members: stats.total_members,
                            total_points: stats.total_points
                        }));
    
                        summary.clear().rows.add(summaryData).draw();
                    }
                });
            }


            $('#btn_refresh').click(loadReport);


            $('#btnexcel').click(function(){

                var referral_id = $('#refferal_id').val();
                var date_start   = $('.start-datepicker.flatpickr-input').val();
                var date_end   = $('.end-datepicker.flatpickr-input').val();

                $(this).closest("a").attr("href","generate-excel-referral?referral_id="+referral_id+"&start_date="+date_start+"&end_date="+date_end);

            });

            loadReport(); 

            var showNotification = function(obj){

                PNotify.removeAll(); //remove all notifications
                new PNotify({
                    title:  obj.title,
                    text:  obj.msg,
                    type:  obj.stat
                });

            };

            var showList= function(f){
                if(f == 'show_table'){
                    $('#div_list').show();
                    $('#div_input').hide();
                }else if(f == 'show_input'){
                    $('#div_list').hide();
                    $('#div_input').show();
                }
            }



    });//document