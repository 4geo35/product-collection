@php(list($count, $list) = \GIS\ProductCollection\Facades\ProductCollectionActions::getShortItemList($product))
@if ($count)
    <div class="mt-indent-double mb-indent">
        <x-tt::h4 class="font-semibold">Добавить к покупке</x-tt::h4>
        <div class="mt-indent space-y-indent-xs">
            @foreach($list as $item)
                @php($product = \GIS\CategoryProduct\Facades\ProductActions::getTeaserData($item->id))
                <x-pct::product.teaser :$product :is-preview="true" />
            @endforeach
        </div>
    </div>
    @if ($count > config("product-collection.previewItemCount"))
        <div x-data>
            <button type="button"
                    @click="$dispatch('move-to-collections', {}, { window: true })"
                    class="btn btn-sm space-x-indent-half text-body border-stroke bg-white hover:bg-stroke/10 transition-colors">
                <span>Все рекомендации</span> <x-tt::ico.arrow-right />
            </button>
        </div>
    @endif
@endif
