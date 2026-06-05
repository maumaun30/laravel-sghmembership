$(document).ready(function(){
    
    function loadTotals() {

        $.ajax({
            "dataType" : "JSON",
            "type"       : "GET",
            "url"        : "get-total-queue",
            "beforeSend" : function(){ 
            },
            "success"    : function(res){

                $('.s_total_queue').html(res.totalcount);

            }
        });
    }

    loadTotals();
    
    //setInterval(function(){

        //loadTotals();

    //}, 15000);
                          
    

});//document