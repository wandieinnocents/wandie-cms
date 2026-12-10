
@extends('backend.layouts_backend.master2')

@section('title')
   Sub County Details
@endsection
@section('content')
  
  {{-- header --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0"> Sub County Details </h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">

        <a href="/admin/sub_counties/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Add Sub County
            </button> </a>
        <a href="/admin/sub_counties"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="eye"></i>
                View  Sub Counties
            </button> </a>


    </div>
</div>
<hr>

{{-- end header --}}


         
                    <div class="row" style="margin-top:30px;">
                        <div class="col-md-2">

                        </div>
                        <div class="col-md-8">
                                <div class="card-body">
                                    <div class="card">
                                        <ul class="list-group list-group-flush">
                                          <li class="list-group-item"><strong>County</strong></li>
                                          <li class="list-group-item">
                                            {{ $sub_county->county->county_name  }}
                                          </li>

                                          <li class="list-group-item"><strong>Sub County </strong></li>
                                          <li class="list-group-item">
                                            {{ $sub_county->sub_county_name  }}
                                          </li>

                                         

                                        </ul>
                                      </div>

                                </div>
                              
                        </div>
                        <div class="col-md-2">

                        </div>
                    </div>
                    
            


            
            

@endsection
