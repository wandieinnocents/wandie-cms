

    var rowCounter = 0;

    function addRowExcludes() {
        rowCounter++;

        var newRowExcludes = `
        <div class="row mb-2">
            <div class="col-md-8">
                <input type="text" class="form-control" name="tour_excludes[]" placeholder="Exclude ${rowCounter + 1}" required>
            </div>
         
            <div class="col-md-2">
                <button type="button" class="btn btn-danger" onclick="removeRowExcludes(this)">Remove</button>
            </div>
        </div>
    `;

        $('#rowsContainerExcludes').append(newRowExcludes);
    }

    function removeRowExcludes(button) {
        $(button).closest('.row').remove();
    }

