    $(document).ready(function(){

            $(".start-datepicker").val('');
            $(".end-datepicker").val('');

            $(".start-datepicker").flatpickr({altInput:!0,altFormat:"F j, Y",dateFormat:"Y-m-d"});
            $(".end-datepicker").flatpickr({altInput:!0,altFormat:"F j, Y",dateFormat:"Y-m-d"});

            let monthlyTable = $('#tbl_monthly_totals').DataTable({
                columns: [
                    { data: 'month' },
                    { data: 'cards_sold' },
                    { data: 'total_sales' },
                    { data: 'year_num', visible: false },  // hidden column
                    { data: 'month_num', visible: false }  // hidden column

                ],
                order: [[3, 'asc'], [4, 'asc']], // sort by hidden year & month
                columnDefs: [
                    {
                        targets: 0,  // month column
                        orderData: [3,4]  // sort by hidden columns
                    },
                    {
                        targets: 2,  // total_sales column
                        render: $.fn.dataTable.render.number(',', '.', 2, '₱ ')
                    }
                ]
               // order: [[0, 'asc']] // sort by year_num ASC, then month_num ASC
            });

            let membershipTable = $('#tbl_memberships').DataTable({
                columns: [
                    { data: 'member.member_fname', defaultContent: '' },
                    { data: 'promo.promo_code', defaultContent: '' },
                    { data: 'or_number' },
                    { data: 'member_promo_amount' },
                    { data: 'payment_date' },
                    { data: 'payment_method' },
                    { data: 'merchant_reference_id' },
                    { data: 'transaction_reference_id' }
                ],
                order: [[4, 'asc']]
            });

            function loadReport() {

                var payment_method   = $('#payment_method').val();
                var date_start   = $('.start-datepicker.flatpickr-input').val();
                var date_end   = $('.end-datepicker.flatpickr-input').val();

                $.ajax({
                    url: "load-sales-report",
                    bFilter         : false,
                    bPaginate       : true,
                    bLengthChange   : false,
                    dom            : '<"generate">frtip',
                    oLanguage      : { "sSearch": "Search: ", "sProcessing": "Please wait..." },
                    data: {
                        payment_method : payment_method,
                        start_date: date_start,
                        end_date: date_end
                    },
                    success: function(res) {
                        $('#cards_sold').text(res.cards_sold);

                        monthlyTable.clear().rows.add(res.monthly_totals).draw();
                        membershipTable.clear().rows.add(res.membership_list).draw();
                    }
                });
            }

            $('#btn_refresh').click(loadReport);


            $('#btnexcel').click(function(){

                var payment_method   = $('#payment_method').val();
                var date_start   = $('.start-datepicker.flatpickr-input').val();
                var date_end   = $('.end-datepicker.flatpickr-input').val();

                $(this).closest("a").attr("href","generate-excel-sales?payment_method="+payment_method+"&start_date="+date_start+"&end_date="+date_end);

            });

            loadReport(); // initial load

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