
@extends('backend.layouts_backend.master2')

@section('title')
   Agent Details
@endsection
@section('content')
  
  {{-- header --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Agent Details </h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">

        <a href="/admin/agents/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Add District
            </button> </a>
        <a href="/admin/agents"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="eye"></i>
                View Agents
            </button> </a>


            <a href="{{ route('agent.print_agent_report', ['id' => $agent->id]) }}"><button type="button" class="btn btn-secondary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="eye"></i>
               Print Report
            </button> </a>


    </div>
</div>
<hr>

{{-- end header --}}


         
                    <div class="row" style="margin-top:30px;">
                        <div class="col-md-3">

                        </div>
                        <div class="col-md-6">
                                <div class="card-body">
                                    <div class="card">

                                        <div class="card-header bg-success text-white">
                                            Agent details 
                                          </div>

                                        <ul class="list-group">
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                              <span><strong>District </strong></span>
                                              <span>{{ $agent->district->name  }}</span>
                                            </li>

                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                              <span><strong>County </strong></span>
                                              <span> {{ $agent->county->county_name  ?? ''  }}</span>
                                            </li>

                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                              <span><strong>Sub County </strong></span>
                                              <span> {{ $agent->sub_county->sub_county_name  ?? ''  }}</span>
                                            </li>

                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span><strong>Parish </strong></span>
                                                <span> {{ $agent->parish->parish_name  ?? ''  }}</span>
                                              </li>

                                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span><strong>Village </strong></span>
                                                <span> {{ $agent->village->village_name  ?? ''  }}</span>
                                              </li>

                                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span><strong>Village </strong></span>
                                                <span> {{ $agent->fullname   ?? '' }} </span>
                                              </li>

                                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span><strong>Phone </strong></span>
                                                <span> {{ $agent->phone  ?? ''  }} </span>
                                              </li>

                                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span><strong>Email </strong></span>
                                                <span> {{ $agent->email   ?? '' }} </span>
                                              </li>



                                          </ul>


                                      </div>

                                </div>
                              
                        </div>
                        <div class="col-md-3">

                        </div>
                    </div>
                    
            


            
            

@endsection
