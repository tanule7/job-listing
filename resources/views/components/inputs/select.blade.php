@props(['id', 'name', 'label' =>null , 'value' => '', 'options' => [] , 'rows' = >'7' , 'cols'=>'30'])


<div class="mb-4">
    @if($label)
    <label class="block text-gray-700" for="{{$id}}">{{$label}}</label>
    @endif
    <select
        id="{{$id}}"
        name="{{$name}}"
        class="w-full px-4 py-2 border rounded focus:outline-none @error($name) border-red-500 @enderror"
        
    >   
        <option value="Full-Time" {{old('job_type') == 'Full-Time' ? 'selected' : ''}}>
            Full-Time
        </option>
        <option value="Part-Time" {{old('job_type') == 'Part-Time' ? 'selected' : ''}}>>Part-Time</option>
        <option value="Contract" {{old('job_type') == 'Contract' ? 'selected' : ''}}>>Contract</option>
        <option value="Temporary" {{old('job_type') == 'Temporary' ? 'selected' : ''}}>>Temporary</option>
        <option value="Internship" {{old('job_type') == 'Intership' ? 'selected' : ''}}>>Internship</option>
        <option value="Volunteer" {{old('job_type') == 'Volunteer' ? 'selected' : ''}}>>Volunteer</option>
        <option value="On-Call" {{old('job_type') == 'On-Call' ? 'selected' : ''}}>>On-Call</option>
    </select>
    @error('job_type')
        <p class="text-500 text-sm mt-1">{{$message}}</p>
    @enderror
</div>
