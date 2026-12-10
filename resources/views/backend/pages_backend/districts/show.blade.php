
@extends('backend.layouts_backend.master2')

@section('title')
    District Details
@endsection
@section('content')
  
  {{-- header --}}
  <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0"> District Details </h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">

        <a href="/admin/districts/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Add District
            </button> </a>
        <a href="/admin/districts"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="eye"></i>
                View Districts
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
                                         
                                          
                                          <li class="list-group-item"><strong>District Name</strong></li>
                                          <li class="list-group-item">
                                            {{ $district->name  }}
                                          </li>
                                        </ul>
                                      </div>

                                </div>
                              
                        </div>
                        <div class="col-md-2">

                        </div>
                    </div>
                    
            


            
            

@endsection
