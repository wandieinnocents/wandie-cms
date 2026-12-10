
var rowCounter = 0;

function addRow() {
    rowCounter++;

    var newRow = `
    <div class="row mb-2">
        <div class="col-md-2">
            <input type="number" class="form-control" name="itenary[${rowCounter}][day_number]" placeholder="Add day" required>
        </div>
        <div class="col-md-2">
            <input type="time" class="form-control" name="itenary[${rowCounter}][time]" placeholder="Add time" required>
        </div>
        <div class="col-md-6">
            <input type="text" class="form-control" name="itenary[${rowCounter}][description]" placeholder="Add descripiton" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button>
        </div>
    </div>
`;

    $('#rowsContainerItenary').append(newRow);
}

function removeRow(button) {
    $(button).closest('.row').remove();
}