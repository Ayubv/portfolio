@extends('layouts.admin_master')

@section('content')
<div class="container-fluid px-4">

       <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card shadow-lg mb-2 border-0">
                                    <img src="{{asset('backend/images/carda4.png')}}" class="card-img-top" alt="...">
                                    <div class="card-body bg">
                                      <h5 class="card-title text-center card-text">Card</h5>

                                    </div>
                                  </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card shadow-lg mb-2 border-0">
                                    <img src="{{asset('backend/images/card1.png')}}" class="card-img-top" alt="...">
                                    <div class="card-body bg">
                                      <h5 class="card-title text-center card-text">Card </h5>

                                    </div>
                                  </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card shadow-lg mb-2 border-0">
                                    <img src="{{asset('backend/images/carda3.jpg')}}" class="card-img-top" alt="...">
                                    <div class="card-body bg">
                                      <h5 class="card-title text-center card-text">Card</h5>

                                    </div>
                                  </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card shadow-lg mb-2 border-0">
                                    <img src="{{asset('backend/images/carda2.jpg')}}" class="card-img-top" alt="...">
                                    <div class="card-body bg">
                                      <h5 class="card-title text-center card-text">Card</h5>

                                    </div>
                                  </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Area Chart Example
                                    </div>
                                    <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Bar Chart Example
                                    </div>
                                    <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                        </div>
</div>

@endsection
