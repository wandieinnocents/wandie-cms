
var rowCounterProximity = 0;

function addProximityRow() {
    rowCounterProximity++;

    var newRow = `
    <div class="row mb-2">
   

    <div class="row">
    <hr>
        <div class="col-md-4" style="margin-top:10px;">
            <select name="proximity[${rowCounterProximity}][place_category]" class="form-select">
                    <option value="null"> -- Select Category -- </option>
                    <option value="restaurant"> Restaurant </option>
                    <option value="shopping_mall"> Shopping Mall </option>
                    <option value="police_station"> Police Station </option>
                    <option value="school"> School  </option>
                    <option value="hospital"> Hospital  </option>
                    <option value="sports_ground"> Sports Ground </option>
                    <option value="christian_worship_place"> Christian Worship Place </option>
                    <option value="moslem_worship_place"> Moslem Worship Place</option>
       
            </select>
        </div>
        <div class="col-md-5" style="margin-top:10px;">
            <input type="text" class="form-control"
                name="proximity[${rowCounterProximity}][name]" placeholder="Place Name" required>
        </div>

        <div class="col-md-2" style="margin-top:10px;">
            <input type="text" class="form-control"
                name="proximity[${rowCounterProximity}][distance]" placeholder="Distance" required>
        </div>
        <div class="col-md-1" style="margin-top:10px;">
            <a> <button onclick="removeProximityRow(this)"
                class="btn btn-danger shadow btn-xs sharp"> <span
                    class="fa fa-trash"> </button> </a>
        </div>

   

        <div class="col-md-4" style="margin-top:10px;">
            <input type="text" class="form-control"
                name="proximity[${rowCounterProximity}][time]" placeholder="Time Proximity"
                required>
        </div>

        <div class="col-md-7" style="margin-top:10px;">
            <input type="text" class="form-control"
                name="proximity[${rowCounterProximity}][address]" placeholder="Address" required>
        </div>

    </div>

</div>


`;

    $('#rowsProximityContainer').append(newRow);
}

function removeProximityRow(button) {
    $(button).closest('.row').remove();
}