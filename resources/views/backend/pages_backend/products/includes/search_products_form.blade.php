<div class="card filter-panel mb-3">
    <div class="card-body">
        <div class="row d-flex justify-content-center">
            <div class="col-md-2 d-none d-md-block"></div>
            <div class="col-12 col-md-10 align-items-center mx-auto">
                <form method="post" action="{{ route('products.search') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md">
                            <div class="form-group ">
                                <label>Select Period
                                </label>
                                <select class="form-control form-select search_data" name="dates" id="dates">
                                    <option value="">-- Select --</option>
                                    <option value="today">Today</option>
                                    <option value="yesterday">Yesterday</option>
                                    <option value="custom_date">Custom Date</option>
                                    <option value="custom_date_range">Date Range</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-md" id="custom_date_group" style="display: none;">
                            <div class="form-group">
                                <label>Custom Date</label>
                                <div class="input-group">
                                    <input type="date" name="custom_date" id="custom_date" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="col-md" id="start_date_group" style="display: none;">
                            <div class="form-group">
                                <label>Start Date</label>
                                <div class="input-group">
                                    <input type="date" name="start_date" id="start_date" class="form-control">
                                    <span class="input-group-addon"><i class="icon-calender"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md" id="end_date_group" style="display: none;">
                            <div class="form-group">
                                <label>End Date</label>
                                <div class="input-group">
                                    <input type="date" name="end_date" id="end_date" class="form-control">
                                    <span class="input-group-addon"><i class="icon-calender"></i></span>
                                </div>

                            </div>
                        </div>

                        <div class="col-md">
                            <div class="form-group">
                                <label> Search </label>
                                <div class="position-relative">
                                    <input type="text" name="product_search" id="product_search" class="form-control"
                                        placeholder="Search Name or Code" autocomplete="off">
                                    <div id="product_search_results"
                                        class="position-absolute w-100 bg-white border rounded shadow-lg"
                                        style="display: none; z-index: 1000; max-height: 200px; overflow-y: auto; top: 100%; left: 0; color: #333;">
                                        <!-- Search results will be populated here -->
                                    </div>
                                </div>
                                <input type="hidden" name="product_id" id="selected_product_id" value="">
                            </div>
                        </div>



                        <div class="col-md">
                            <div class="form-group">
                                <label></label><br>

                                <div class="input-group">
                                    <button type="submit" class="btn btn-success"><i class="fa fa-paper-plane"></i>
                                        Search
                                    </button>
                                </div>

                            </div>
                        </div>

                    </div>

                </form>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-md">
                <div class="row">
                    <div class="col col-md text-center">
                        <p>{{ $searched_data_string ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>



    </div>

</div><br>