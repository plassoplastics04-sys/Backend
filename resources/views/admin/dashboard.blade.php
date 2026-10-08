@extends('admin.layout.app')
@section('content')
<style>
    .my-card {
        position: absolute;
        left: 40%;
        top: -20px;
        border-radius: 50%;
    }

    .highcharts-figure,
    .highcharts-data-table table {
        min-width: 310px;
        max-width: 800px;
        margin: 1em auto;
    }

    #container {
        height: 400px;
    }

    .highcharts-data-table table {
        font-family: Verdana, sans-serif;
        border-collapse: collapse;
        border: 1px solid #ebebeb;
        margin: 10px auto;
        text-align: center;
        width: 100%;
        max-width: 500px;
    }

    .highcharts-data-table caption {
        padding: 1em 0;
        font-size: 1.2em;
        color: #555;
    }

    .highcharts-data-table th {
        font-weight: 600;
        padding: 0.5em;
    }

    .highcharts-data-table td,
    .highcharts-data-table th,
    .highcharts-data-table caption {
        padding: 0.5em;
    }

    .highcharts-data-table thead tr,
    .highcharts-data-table tr:nth-child(even) {
        background: #f8f8f8;
    }

    .highcharts-data-table tr:hover {
        background: #f1f7ff;
    }

    .highcharts-credits {
        display: none !important;
    }
</style>
<div class="row m-t-n-md">
    <div class="col-lg-12">
        <div class="wrapper wrapper-content" style="min-height: 575px;">
            <div class="row">
                @if(access('user_management','view'))
                <div class="col-md-3">
                    <div class="card border-info mx-sm-1 p-3 mt-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-users" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Total Sellers</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$totalSeller ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                @endif
                <!-- @if(access('account_request','view'))
                <div class="col-md-3">
                    <div class="card border-danger mx-sm-1 p-3 mt-3">
                        <div class="card border-danger shadow text-danger p-3 my-card"><span class="fa fa-briefcase" aria-hidden="true"></span></div>
                        <div class="text-danger text-center mt-3">
                            <h4>Seller Account Request</h4>
                        </div>
                        <div class="text-danger text-center mt-2">
                            <h1>{{$sellerAccountRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-warning mx-sm-1 p-3 mt-3">
                        <div class="card border-warning shadow text-warning p-3 my-card"><span class="fa fa-inbox" aria-hidden="true"></span></div>
                        <div class="text-warning text-center mt-3">
                            <h4>Buyer Account Request</h4>
                        </div>
                        <div class="text-warning text-center mt-2">
                            <h1>{{$buyerAccountRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                @endif -->
                @if(access('order_management','view'))
                <div class="col-md-3 mt-3">
                    <div class="card border-danger mx-sm-1 p-3">
                        <div class="card border-danger shadow text-danger p-3 my-card"><span class="fa fa-briefcase" aria-hidden="true"></span></div>
                        <div class="text-danger text-center mt-3">
                            <h4>Seller Custom Request</h4>
                        </div>
                        <div class="text-danger text-center mt-2">
                            <h1>{{$sellerRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card border-warning mx-sm-1 p-3">
                        <div class="card border-warning shadow text-warning p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-warning texSeller Completed Orderst-center mt-3">
                            <h4>In Process Orders(Seller)</h4>
                        </div>
                        <div class="text-warning text-center mt-2">
                            <h1>{{$sellerOngoingRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-3">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Seller Completed Orders</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$sellerCompletedRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                @endif
                <div class="col-md-3">
                    <div class="card border-success mx-sm-1 p-3 mt-5">
                        <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-user-circle" aria-hidden="true"></span></div>
                        <div class="text-success text-center mt-3">
                            <h4>Total Buyers</h4>
                        </div>
                        <div class="text-success text-center mt-2">
                            <h1>{{$totalBuyer ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                @if(access('order_management','view'))
                <div class="col-md-3 mt-5">
                    <div class="card border-success mx-sm-1 p-3">
                        <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-briefcase" aria-hidden="true"></span></div>
                        <div class="text-success text-center mt-3">
                            <h4>Buyer Custom Request</h4>
                        </div>
                        <div class="text-success text-center mt-2">
                            <h1>{{$buyerRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mt-5">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>In Process Orders(buyer)</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$buyerOngoingRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mt-5">
                    <div class="card border-success mx-sm-1 p-3">
                        <div class="card border-success shadow text-success p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-success text-center mt-3">
                            <h4>Buyer Completed Orders</h4>
                        </div>
                        <div class="text-success text-center mt-2">
                            <h1>{{$buyerCompletedRequest ?? 0}}</h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mt-5">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Total Inventory Product</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$inventoryProduct ?? 0}}</h1>
                        </div>
                    </div>
                </div> 

                <div class="col-md-3 mt-5">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Seller Inventory Product</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$inventoryProductseller ?? 0}}</h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mt-5">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Buyer Inventory Product</h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$inventoryProductbuyer ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                

                <div class="col-md-3 mt-5">
                    <div class="card border-info mx-sm-1 p-3">
                        <div class="card border-info shadow text-info p-3 my-card"><span class="fa fa-shopping-cart" aria-hidden="true"></span></div>
                        <div class="text-info text-center mt-3">
                            <h4>Successful Delivery </h4>
                        </div>
                        <div class="text-info text-center mt-2">
                            <h1>{{$inventoryDelieveredProducts ?? 0}}</h1>
                        </div>
                    </div>
                </div>
                @endif
                {{-- <div class="col-md-3 mt-5">
                    <div class="card border-danger mx-sm-1 p-3">
                        <div class="card border-danger shadow text-danger p-3 my-card" ><span class="fa fa-rupee" aria-hidden="true"></span></div>
                        <div class="text-danger text-center mt-3"><h4>Total Revenue</h4></div>
                        <div class="text-danger text-center mt-2"><h1>{{$revenue ?? 0}}</h1>
            </div>
        </div>
    </div> --}}




    {{Session::flash('message', 'This is a message!')}}
</div>
</div>
</div>
</div>
<div class="row m-t-n-md">
    <div class="col-lg-12">
        <!-- <h2 style="text-align:center;">Bar Chart </h2> -->
        <div class="panel panel-primary">
            <figure class="highcharts-figure">
                <div id="container"></div>

            </figure>
        </div>



        <div class="row m-t-n-md">
            <div class="col-lg-12">
                <!-- <h2 style="text-align:center;">Bar Chart </h2> -->
                <div class="panel panel-primary">
                    <figure class="highcharts-figure">
                        <div id="container"></div>

                    </figure>
                </div>


            </div>




            @endsection
            @section('script')
            <script src="https://code.highcharts.com/highcharts.js"></script>
            <script src="https://code.highcharts.com/modules/exporting.js"></script>
            <script src="https://code.highcharts.com/modules/export-data.js"></script>
            <script src="https://code.highcharts.com/modules/accessibility.js"></script>

            <script>
                $(document).ready(function() {
                    var data = JSON.parse("{{$buyerGraphData}}");

                    Highcharts.chart('container', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'No. of orders assigned by every month'
                        },

                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: ''
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} </b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Total Buyers',
                            data: data
                            // data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]

                            // }, {
                            //     name: 'New York',
                            //     data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]

                            // }, {
                            //     name: 'London',
                            //     data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]

                            // }, {
                            //     name: 'Berlin',
                            //     data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]

                        }]
                    });
                });
            </script>

            @endsection