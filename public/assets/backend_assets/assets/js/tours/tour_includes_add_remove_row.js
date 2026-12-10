

    var rowCounter = 0;

    function addRowIncludes() {
        rowCounter++;

        var newRowIncludes = `
        <div class="row mb-2">
            <div class="col-md-8">
                <input type="text" class="form-control" name="tour_includes[]" placeholder="Include ${rowCounter + 1}" required>
            </div>
         
            <div class="col-md-2">
                <button type="button" class="btn btn-danger" onclick="removeRowIncludes(this)">Remove</button>
            </div>
        </div>
    `;

        $('#rowsContainerIncludes').append(newRowIncludes);
    }

    function removeRowIncludes(button) {
        $(button).closest('.row').remove();
    }

