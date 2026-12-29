{{-- create.blade.php --}}
<x-default-layout>
 
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('tasks.index') }}" class="btn btn-light btn-sm">← Back</a>
    <h4 class="mb-0">নতুন Task তৈরি করুন</h4>
</div>
 
<form action="{{ route('tasks.store') }}" method="POST">
@csrf
@include('pages.tasks._form')
</form>
 
@if (!empty($prefill))
<script>
    (function (data) {
        var form = document.querySelector('form[action="{{ route('tasks.store') }}"]');
        if (!form) return;
        Object.keys(data).forEach(function (name) {
            var el = form.querySelector('[name="' + name + '"]');
            if (!el) {
                el = document.createElement('input');
                el.type = 'hidden';
                el.name = name;
                form.appendChild(el);
            }
            el.value = data[name];
        });
    })(@json($prefill));
</script>
@endif
</x-default-layout>