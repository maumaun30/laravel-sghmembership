$(document).ready(function(){

    var _barChartCanvas;
    var _barChart;

    var _barChartPoints;
    var _barChartPointsCanvas = $("#barChartPoints").get(0).getContext("2d");

    var _barChartMembershipCanvas;
    var _barChartMembership;

    function loadGraphSummary(year) {

        $('.selected_year').text(year);

        $.ajax({
            type: "GET",
            url: "get-sales-report",
            dataType: "JSON",
            data: { s_year: year },
            success: function(response) {

                var salesPerMonth = response.months;
                var currentYearData = response.currentYearTotals;
                var previousYearData = response.previousYearTotals;

                var grandTotal = currentYearData.reduce((a,b) => a + parseFloat(b), 0);
                $('#span_grand_total').html('( ₱ ' + grandTotal.toLocaleString() + ' )');

                var areaChartData = {
                    labels: salesPerMonth,
                    datasets: [
                        {
                            label: response.previousYear,
                            fillColor: "rgba(255,99,132,0.7)",
                            strokeColor: "rgba(255,99,132,1)",
                            highlightFill: "rgba(255,99,132,0.75)",
                            highlightStroke: "rgba(255,99,132,1)",
                            data: previousYearData
                        },
                        {
                            label: response.currentYear,
                            fillColor: "rgba(60,141,188,0.9)",
                            strokeColor: "rgba(60,141,188,0.8)",
                            highlightFill: "rgba(60,141,188,0.75)",
                            highlightStroke: "rgba(60,141,188,1)",
                            data: currentYearData
                        }
                    ]
                };

                if(_barChart){
                    _barChart.destroy();
                }

                _barChartCanvas = $("#barChart").get(0).getContext("2d");
                _barChart = new Chart(_barChartCanvas).Bar(areaChartData, {
                    scaleBeginAtZero: true,
                    scaleShowGridLines: true,
                    scaleGridLineColor: "rgba(0,0,0,.05)",
                    scaleGridLineWidth: 1,
                    scaleShowHorizontalLines: true,
                    scaleShowVerticalLines: true,
                    barShowStroke: true,
                    barStrokeWidth: 2,
                    barValueSpacing: 5,
                    barDatasetSpacing: 1,
                    responsive: true,
                    maintainAspectRatio: true
                });

            }
        });
    }

    function loadTopReferrals(year) {
        //$('.selected_year').text(year);

        $.ajax({
            type: "GET",
            url: "get-top-referrals",
            dataType: "JSON",
            data: { s_year: year },
            success: function(response) {

                if (!response.success) return;

                var labels = [];
                var totalReferralPoints = [];
                var totalCurrentPoints = [];
                var totalMonthlyPoints = [];

                response.data.forEach(function(item) {
                    labels.push(item.referral_fname + ' ' + item.referral_lname);
                    totalReferralPoints.push(parseFloat(item.total_referral_points));
                    totalCurrentPoints.push(parseFloat(item.total_current_points));
                    totalMonthlyPoints.push(parseFloat(item.total_monthly_points));
                });

                var chartData = {
                    labels: labels,
                    datasets: [
                        {
                            label: "Total Monthly Points",
                            fillColor: "rgba(75,192,192,0.7)",   // Teal
                            strokeColor: "rgba(75,192,192,1)",
                            highlightFill: "rgba(75,192,192,0.75)",
                            highlightStroke: "rgba(75,192,192,1)",
                            data: totalMonthlyPoints
                        },
                        {
                            label: "Total Current Points",
                            fillColor: "rgba(255,159,64,0.7)",   // Orange
                            strokeColor: "rgba(255,159,64,0.8)",
                            highlightFill: "rgba(255,159,64,0.75)",
                            highlightStroke: "rgba(255,159,64,1)",
                            data: totalCurrentPoints
                        },
                        {
                            label: "Total Referral Points",
                            fillColor: "rgba(54,162,235,0.7)",   // Blue
                            strokeColor: "rgba(54,162,235,1)",
                            highlightFill: "rgba(54,162,235,0.75)",
                            highlightStroke: "rgba(54,162,235,1)",
                            data: totalReferralPoints
                        }
                        
                    ]
                };

                if (_barChartPoints) {
                    _barChartPoints.destroy();
                }

                _barChartPointsCanvas = $("#barChartPoints").get(0).getContext("2d");
                _barChartPoints = new Chart(_barChartPointsCanvas).Bar(chartData, {
                    scaleBeginAtZero: true,
                    scaleShowGridLines: true,
                    scaleGridLineColor: "rgba(0,0,0,.05)",
                    scaleGridLineWidth: 1,
                    scaleShowHorizontalLines: true,
                    scaleShowVerticalLines: true,
                    barShowStroke: true,
                    barStrokeWidth: 2,
                    barValueSpacing: 5,
                    barDatasetSpacing: 1,
                    responsive: true,
                    maintainAspectRatio: true
                });
            },
            error: function(err) {
                console.error(err);
            }
        });
    }

    function loadMembershipStats(year) {
        $.ajax({
          type: "GET",
          url: "get-membership-stats",
          dataType: "JSON",
          data: { s_year: year },
          success: function(response) {
              if (!response.success) return;

              var labels = [...Array(12).keys()].map(m => moment(m+1, "M").format("MMM")); 
              var datasets = [];
              var colors = [
                  "rgba(54,162,235,0.7)",   // Blue
                  "rgba(255,99,132,0.7)",   // Red
                  "rgba(255,206,86,0.7)",   // Yellow
                  "rgba(75,192,192,0.7)",   // Teal
                  "rgba(153,102,255,0.7)",  // Purple
                  "rgba(255,159,64,0.7)",   // Orange
                  "rgba(201,203,207,0.7)"   // Gray
              ];

              // group by promo_code
              var groupedData = {};
              response.data.forEach(function(item) {
                  if (!groupedData[item.promo_code]) {
                      groupedData[item.promo_code] = Array(12).fill(0);
                  }
                  groupedData[item.promo_code][item.month_num - 1] = parseInt(item.cardstotal);
              });

              var j = 0;
              for (var promo in groupedData) {
                  var color = colors[j % colors.length];
                  datasets.push({
                      label: promo,
                      fillColor: color,
                      strokeColor: color,
                      highlightFill: color,
                      highlightStroke: color,
                      data: groupedData[promo]
                  });
                  j++;
              }

              var chartData = { labels: labels, datasets: datasets };

   
              var legendHtml = "";
              var k = 0;
              for (var promo in groupedData) {
                  var color = colors[k % colors.length];
                  legendHtml += `<span class="badge" style="background-color:${color};">${promo}</span>`;
                  k++;
              }
              $("#chart-legend-membership").html(legendHtml);


              if (_barChartMembership) {
                  _barChartMembership.destroy();
              }
              _barChartMembershipCanvas = $("#barChartMembership").get(0).getContext("2d");
              _barChartMembership = new Chart(_barChartMembershipCanvas).Bar(chartData, {
                  responsive: true,
                  maintainAspectRatio: false,
                  scaleBeginAtZero: true
              });
          },
          error: function(err) {
              console.error(err);
          }
      });
    }



    loadGraphSummary($('#s_year').val());
    loadTopReferrals($('#s_year').val());
    loadMembershipStats($('#s_year').val());


    $('#s_year').change(function(){
        loadGraphSummary($(this).val());
        loadTopReferrals($(this).val());
        loadMembershipStats($(this).val());
    });

});
