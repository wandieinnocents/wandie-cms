<div class="form-group mb-3">
            <label for="name" class="form-label required">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $record->name ?? '') }}" class="form-control">
            @error('name')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="position" class="form-label required">Position</label>
            <input type="text" id="position" name="position" value="{{ old('position', $record->position ?? '') }}" class="form-control">
            @error('position')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="team_member_category_id" class="form-label required">Category</label>
            <select id="team_member_category_id" name="team_member_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($teamMemberCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('team_member_category_id', $record->team_member_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($teamMemberCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('team-member-category-create')
                        <a href="{{ route('cms.team_member_categories.create') }}">Add a team member category</a> first.
                    @endcan
                </small>
            @endif
            @error('team_member_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="department_id" class="form-label">Department</label>
            <select id="department_id" name="department_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($departmentOptions as $o)
                    <option value="{{ $o->id }}" @selected(old('department_id', $record->department_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('department_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="staff_position_id" class="form-label">Staff Position</label>
            <select id="staff_position_id" name="staff_position_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($staffPositions as $o)
                    <option value="{{ $o->id }}" @selected(old('staff_position_id', $record->staff_position_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('staff_position_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="bio" class="form-label">Bio</label>
            <textarea id="bio" name="bio" rows="4" class="form-control">{{ old('bio', $record->bio ?? '') }}</textarea>
            @error('bio')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->photo))
                <div class="mt-2"><img src="{{ $record->photo }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('photo')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $record->email ?? '') }}" class="form-control">
            @error('email')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $record->phone ?? '') }}" class="form-control">
            @error('phone')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="social_links" class="form-label">Social Links</label>
            <div class="input-group mb-2">
                <span class="input-group-text">Facebook</span>
                <input type="text" inputmode="url" name="social_links[facebook]" value="{{ old('social_links.facebook', $record->social_links['facebook'] ?? '') }}" class="form-control" placeholder="www.example.com">
            </div>
            <div class="input-group mb-2">
                <span class="input-group-text">Twitter</span>
                <input type="text" inputmode="url" name="social_links[twitter]" value="{{ old('social_links.twitter', $record->social_links['twitter'] ?? '') }}" class="form-control" placeholder="www.example.com">
            </div>
            <div class="input-group mb-2">
                <span class="input-group-text">Linkedin</span>
                <input type="text" inputmode="url" name="social_links[linkedin]" value="{{ old('social_links.linkedin', $record->social_links['linkedin'] ?? '') }}" class="form-control" placeholder="www.example.com">
            </div>
            <div class="input-group mb-2">
                <span class="input-group-text">Instagram</span>
                <input type="text" inputmode="url" name="social_links[instagram]" value="{{ old('social_links.instagram', $record->social_links['instagram'] ?? '') }}" class="form-control" placeholder="www.example.com">
            </div>
            @error('social_links')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_leadership" class="form-label">Leadership</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_leadership" value="0">
                <input type="checkbox" id="is_leadership" name="is_leadership" value="1" class="form-check-input" @checked(old('is_leadership', $record->is_leadership ?? false))>
            </div>
            @error('is_leadership')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="sort_order" class="form-label">Display Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label for="is_active" class="form-label">Active</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
            </div>
        </div>
