<section {{ $block->editor_attributes }}>
  <h1 {{ $block->liveUpdate()->text('heading') }} class="text-red-500">{{ $block->settings->heading }}</h1>
</section>
