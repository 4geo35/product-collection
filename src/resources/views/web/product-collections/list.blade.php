@php
    $productCollections = \GIS\ProductCollection\Facades\ProductCollectionActions::getItemListByCollections($product)
@endphp
@if (count($productCollections))
    <div class="space-y-indent"
         x-data
         x-ref="collectionsCoverBlock"
         x-on:move-to-collections.window="$refs.collectionsCoverBlock.scrollIntoView({ behavior: 'smooth' })">
        <x-tt::h3>Рекомендуемые</x-tt::h3>

        <div class="flex flex-col gap-y-indent">
            @foreach($productCollections as $collection)
                @if ($collection->title)
                    <x-tt::h4>{{ $collection->title }}</x-tt::h4>
                @endif
                <div class="space-y-indent-half">
                    @foreach($collection->items as $item)
                        @php($product = \GIS\CategoryProduct\Facades\ProductActions::getTeaserData($item->id))
                        <x-pct::product.teaser :$product />
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endif
