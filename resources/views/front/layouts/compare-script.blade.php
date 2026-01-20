@php
        $compareProducts = Helper::compareProduct();
@endphp

<script>
$(document).on('click', '.add-compare, .remove-compare', function () {
    let id = $(this).data('id');
    let url = $(this).hasClass('add-compare')
        ? "{{ route('compare.add') }}"
        : "{{ route('compare.remove') }}";

    $.post(url, {
        _token: "{{ csrf_token() }}",
        id: id,
        clear: true
    }, function (res) {
        if (!res.status && res.message) {
            alert(res.message);
        } else {
            location.reload(); 
        }
    });
});
</script>

@if(session('open_compare_popup') && count($compareProducts) > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let modal = new bootstrap.Modal(document.getElementById('compareModal'));
            modal.show();
        });
    </script>
    @php session()->forget('open_compare_popup'); @endphp
@endif

<script>
$(document).ready(function () {    
    @if(count($compareProducts) == 1)
    $.get("{{ route('compare.same.category.products') }}", function (products) {
        let select = $('.select-compare-product');
        select.empty().append('<option value="">-- Select Product --</option>');

        products.forEach(function (product) {
            select.append(
                `<option value="${product.id}">${product.name}</option>`
            );
        });
    });
    @endif

    $(document).on('change', '.select-compare-product', function () {
        let id = $(this).val();
        if (!id) return;

        $.post("{{ route('compare.add') }}", {
            _token: "{{ csrf_token() }}",
            id: id
        }, function (res) {
            if (res.status) {
                location.reload(); 
            } else {
                alert(res.message);
            }
        });
    });
});
</script>