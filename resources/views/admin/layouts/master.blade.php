<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>BlackStone</title>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <!-- jQuery (Required) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{asset('resources/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- custom css-->
    <link rel="stylesheet" href="{{ asset('resources/css/style.css')}}">
    <!-- datatable css-->
    <link rel="stylesheet" href="{{asset('resources/css/jquery.dataTables.min.css')}}" />
    <link rel="stylesheet" href="{{asset('resources/dataTables.responsive.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <link href="{{asset('resources/css/select2.min.css')}}" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .invalid-date {
          background-color: #ffc9c9 !important;
          color: #555 !important;
          text-decoration: line-through;
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <div class="overlay"></div>
            <!-- Sidebar-->
            <div class="sidebgleft" id="sidebar-wrapper">
                @include('admin/layouts.sidebar')
            </div>
            <!-- End Sidebar-->
            
            <div id="page-content-wrapper">
                <!-- Top navigation-->
                    @include('admin/layouts.navbar')
                <!--end of navbar-->
                
                <!-- conatiner-->
                <div class="container-fluid">
                    <div class="content-wrapper" id="dashboard">
                        @yield('content')
                    </div>
              </div>
              <!-- end conatiner-->
              
            </div>
    </div>

    <!-- Bootstrap core JS-->
    <script src="{{ asset('resources/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{asset('resources/js/jquery-3.6.1.min.js')}}"></script>
    <script src="{{asset('resources/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('resources/js/dataTables.responsive.js')}}"></script>
    <!-- Core theme JS-->
    <script src="{{asset('resources/js/main.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
      $(document).ready(function () {
        $('#upcomingReservation').dataTable({
          Response: true,
          language: {
            paginate: {
              next: '<img src="assets/images/next.svg">',
              previous: '<img src="assets/images/prev.svg">'
            }
          }
        });
      });
    </script>
 <script>
  $(document).ready(function () {
    $('#upcomingReservation2').DataTable({
      responsive: true,  // 'Response' corrected to 'responsive'
      language: {
        paginate: {
          next: '<img src="assets/images/next.svg">',
          previous: '<img src="assets/images/prev.svg">'
        }
      },
      order: []  // Set default ordering to none
    });
  });
</script>

 <script>
    const ctx = document.getElementById('myBarChart').getContext('2d');
    const myBarChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Feb', 'Mar', 'Apr', 'May'],
        datasets: [
          {
            label: 'Sold',
            data: [0, 0, 1, 2],
            backgroundColor: '#0d3b66'
          },
          {
            label: 'Open',
            data: [0, 0, 0, 5],
            backgroundColor: '#00bcd4'
          },
          {
            label: 'No Opportunity',
            data: [0, 0, 0, 0],
            backgroundColor: '#ff9800'
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top'
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 0.5
            }
          }
        }
      }
    });
  </script>

  <script>
    const ctx2 = document.getElementById('lineChart').getContext('2d');
    const lineChart = new Chart(ctx2, {
      type: 'line',
      data: {
        labels: ['Feb 25', 'Mar 25', 'Apr 25', 'May 25'],
        datasets: [
          {
            label: 'Monthly Sales',
            data: [0, 0, 3000, 3200],
            borderColor: '#0d3b66',
            backgroundColor: '#0d3b66',
            fill: false,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
          },
          {
            label: 'Monthly Goals',
            data: [0, 100, 1000, 3700],
            borderColor: '#00bcd4',
            backgroundColor: '#00bcd4',
            fill: false,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top'
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return value.toLocaleString(); // comma formatting
              }
            }
          }
        }
      }
    });
  </script>

  <script>
    const ctx3 = document.getElementById('commissionChart').getContext('2d');
    const commissionChart = new Chart(ctx3, {
      type: 'line',
      data: {
        labels: ['Feb 25', 'Mar 25', 'Apr 25', 'May 25'],
        datasets: [
          {
            label: 'Commission',
            data: [0, 0, 0, 3],
            borderColor: '#0d3b66',
            backgroundColor: '#0d3b66',
            tension: 0.4,
            fill: false,
            pointRadius: 5,
            pointHoverRadius: 7
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top'
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            suggestedMax: 3,
            ticks: {
              stepSize: 0.5
            }
          }
        }
      }
    });
  </script>

  <script>
  $(function () {
    const invalidDates = [
      moment().add(2, 'days').format('YYYY-MM-DD'),
      moment().add(3, 'days').format('YYYY-MM-DD'),
      moment().add(5, 'days').format('YYYY-MM-DD')
    ];

    $('#daterange').daterangepicker({
      autoUpdateInput: false,
      showDropdowns: true,
      alwaysShowCalendars: true,
      showCustomRangeLabel: true,
      showClearButton: true,
      linkedCalendars: true,
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      locale: {
        cancelLabel: 'Clear'
      },
      isInvalidDate: function (date) {
        return invalidDates.includes(date.format('YYYY-MM-DD'));
      }
    });

    // Display selection in input
    $('#daterange').on('apply.daterangepicker', function (ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
    });

    // Clear input on cancel
    $('#daterange').on('cancel.daterangepicker', function (ev, picker) {
      $(this).val('');
    });
  });
</script>

 <!-- close success & error message -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                ['alertSuccess', 'alertError'].forEach(function(id) {
                    var alert = document.getElementById(id);
                    if (alert) {
                        var bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                });
            }, 2000);
        });
    </script>
    
</body>
</html>