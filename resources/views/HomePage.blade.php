

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

</head>
<style>
.btn-primary{
background-color:#2C2726 !important; font-weight:600 !important;
}
.btn-primary:hover{
background-color: #7B0000 !important;
}

</style>
<body>
    <x-header></x-header>
<form action="/SaveUser" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="container-fluid  text-center" style="position:relative; top:5vw;">


@if ($errors->any())
    <div class="row">
    <div class="col">

    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>


</div>
    </div>
    @endif

        @if (Session::has('AddNewSiteSuccess'))



<div class="row">
    <div class="col">

        <div class="alert alert-success" role="alert">
       {{ Session::get('AddNewSiteSuccess')}}

    </div>
</div>
    </div>
<br>
    @endif


    @if (Session::has('AddNewSiteFail'))



    <div class="row">
        <div class="col">

            <div class="alert alert-danger" role="alert">
           {{ Session::get('AddNewSiteFail')}}

        </div>
    </div>
        </div>
    <br>
        @endif

    @if (Session::has('AddNewRolloutRequestFail'))



    <div class="row">
        <div class="col">

            <div class="alert alert-danger" role="alert">
           {{ Session::get('AddNewRolloutRequestFail')}}

        </div>
    </div>
        </div>
    <br>
        @endif




        @if (Session::has('AddNodeRequestSuccess'))

        <div class="row">
            <div class="col">

                <div class="alert alert-success" role="alert">
               {{ Session::get('AddNodeRequestSuccess')}}

            </div>
        </div>
            </div>
        <br>
            @endif


    @if (Session::has('EditRequestSuccess'))


    <div class="row">
        <div class="col">

            <div class="alert alert-success" role="alert">
            {{ Session::get('EditRequestSuccess')}}

        </div>
    </div>
        </div>
    <br>
        @endif





        @if (Session::has('AddNewRolloutRequest'))


    <div class="row">
        <div class="col">

            <div class="alert alert-success" role="alert">
            {{ Session::get('AddNewRolloutRequest')}}

        </div>
    </div>
        </div>
    <br>
        @endif



        @if (Session::has('RollOutRequestReject'))


    <div class="row">
        <div class="col">

            <div class="alert alert-success" role="alert">
            {{ Session::get('RollOutRequestReject')}}

        </div>
    </div>
        </div>
    <br>
        @endif






<div class="row">
    <div class="col">

    </div>
    </div>


    <div class="row">
    <div class="col-6">
        <div id="chart" style="box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px; padding:0;"></div>
    </div>

    <div class="col-6">
        <div id="chart2" style="box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;"></div>

    </div>
    </div>
        </div>
    </form>

    <script>


        var options = {
          series: [{
          name: 'PAT',
          data: [44, 55, 57, 56, 61, 58, 63, 60, 66]
        }, {
          name: 'PAC',
          data: [76, 85, 101, 98, 87, 105, 91, 114, 94]
        }, {
          name: 'Invoices',
          data: [35, 41, 36, 26, 45, 48, 52, 53, 41]
        }],
          chart: {
          type: 'bar',
          height: 350,

    background: '#fff'
        },
        plotOptions: {

          bar: {
            horizontal: false,
            columnWidth: '55%',
            borderRadius: 5,
            borderRadiusApplication: 'end'
          },


        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
        },
        yaxis: {
          title: {
          }
        },
        fill: {
          opacity: 1
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return " " + val +""
            }
          }
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();





          var options = {
          series: [44, 55, 67],
          chart: {
          height: 350,
          type: 'radialBar',

    background: '#fff'
        },
        plotOptions: {
          radialBar: {
            dataLabels: {
              name: {
                fontSize: '22px',
              },
              value: {
                fontSize: '16px',
              },
              total: {
                show: true,
                label: 'Total',
                formatter: function (w) {
                  // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                  return 249
                }
              }
            }
          }
        },
        labels: ['PAT', 'PAC', 'Invoices'],
        };

        var chart = new ApexCharts(document.querySelector("#chart2"), options);
        chart.render();



    </script>
    </body>
    </html>
