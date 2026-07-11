{{-- Shared form partial used by create and edit --}}

<div class="row">

    {{-- Student --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
        <select name="student_id" class="form-select" required>
            <option value="">— Select Student —</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}"
                    {{ old('student_id', $placement->student_id ?? '') == $student->id ? 'selected' : '' }}>
                    {{ $student->user->name }} — {{ $student->roll_no }} ({{ $student->course->course_name }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Placement Status <span class="text-danger">*</span></label>
        <select name="placement_status" class="form-select" required>
            <option value="1" {{ old('placement_status', $placement->placement_status ?? '1') == '1' ? 'selected' : '' }}>
                Placed
            </option>
            <option value="0" {{ old('placement_status', $placement->placement_status ?? '') == '0' ? 'selected' : '' }}>
                In Progress
            </option>
        </select>
    </div>

    {{-- Company Name --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
        <input type="text"
               name="company_name"
               class="form-control"
               placeholder="e.g. Infosys, TCS, Wipro"
               value="{{ old('company_name', $placement->company_name ?? '') }}"
               required>
    </div>

    {{-- Position / Role --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Position / Role</label>
        <input type="text"
               name="position"
               class="form-control"
               placeholder="e.g. Software Engineer, Data Analyst"
               value="{{ old('position', $placement->position ?? '') }}">
    </div>

    {{-- Package / CTC --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Package / CTC <span class="text-danger">*</span></label>
        <input type="text"
               name="package"
               class="form-control"
               placeholder="e.g. 4.5 LPA, ₹35,000/month"
               value="{{ old('package', $placement->package ?? '') }}"
               required>
    </div>

    {{-- Location --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Location</label>
        <input type="text"
               name="location"
               class="form-control"
               placeholder="e.g. Bangalore, Remote"
               value="{{ old('location', $placement->location ?? '') }}">
    </div>

    {{-- Placement Date --}}
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Placement / Joining Date</label>
        <input type="date"
               name="placement_date"
               class="form-control"
               value="{{ old('placement_date', isset($placement->placement_date) ? $placement->placement_date->format('Y-m-d') : '') }}">
    </div>

    {{-- Remarks --}}
    <div class="col-md-12 mb-3">
        <label class="form-label fw-semibold">Remarks</label>
        <textarea name="remarks"
                  class="form-control"
                  rows="3"
                  placeholder="Optional notes about this placement...">{{ old('remarks', $placement->remarks ?? '') }}</textarea>
    </div>

</div>
