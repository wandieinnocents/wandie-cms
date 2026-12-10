{{--
    Not yet included anywhere (Stage 2 will @include this behind a Project Settings "Enable Project Cover" /
    "Enable Project Media" toggle, in create.blade.php / edit.blade.php - remember to add
    enctype="multipart/form-data" back to the <form> tag when this is wired up).
--}}

<div class="col">
    <label for="" class="form-label"> Project Cover </label>
    <input type="file" name="project_image" id="">
    <br>

    @if ($errors->has('project_image'))
        <div class="alert alert-danger" role="alert">
            {{ $errors->first('project_image') }}
        </div>
    @endif
</div>

<div class="col">
    <label for="" class="form-label"> Project Media </label>
    <input type="file" name="project_image_gallery[]" multiple id="">
    <br>

    @if ($errors->has('project_image_gallery'))
        <div class="alert alert-danger" role="alert">
            {{ $errors->first('project_image_gallery') }}
        </div>
    @endif
</div>
