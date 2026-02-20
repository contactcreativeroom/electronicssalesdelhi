<div class="shop-product-fillter mb-4">
    <div class="totall-product">
        <p> We found <strong class="text-brand">{{$products->total()}}</strong> items for you!</p>
    </div>
</div>
<div class="row product-grid-3">
    @foreach($products as $product)
        <div class="col-lg-4 col-md-4 col-12 col-sm-6">
            {!! Helper::getProductHtml($product) !!}
        </div>
    @endforeach
</div>
<!--pagination-->
<!-- <div class="pagination-area mt-15 mb-sm-5 mb-lg-0">
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-start">
            <li class="page-item active"><a class="page-link" href="#">01</a></li>
            <li class="page-item"><a class="page-link" href="#">02</a></li>
            <li class="page-item"><a class="page-link" href="#">03</a></li>
            <li class="page-item"><a class="page-link dot" href="#">...</a></li>
            <li class="page-item"><a class="page-link" href="#">16</a></li>
            <li class="page-item"><a class="page-link" href="#"><i class="fi-rs-angle-double-small-right"></i></a></li>
        </ul>
    </nav>
</div> -->
<div class="pagination-area mt-15 mb-sm-5 mb-lg-0" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
    <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 4px;">
        {!! $products->withQueryString()->links() !!}
    </div>
</div>