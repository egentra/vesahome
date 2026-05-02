@if(!empty($seo) && !empty($seo->faq) && is_array($seo->faq))

<div class="space-y-3">

@foreach($seo->faq as $index => $faq)

<details class="group border border-gray-200 rounded-xl bg-white shadow-sm transition hover:shadow-md">

<summary class="flex items-center justify-between cursor-pointer p-5 text-left">

<span class="font-semibold text-gray-900 text-lg leading-snug">
{{ $faq['question'] ?? '' }}
</span>

<span class="ml-4 transition-transform duration-300 group-open:rotate-180">

<svg xmlns="http://www.w3.org/2000/svg"
class="w-5 h-5 text-gray-500"
fill="none"
viewBox="0 0 24 24"
stroke="currentColor">

<path stroke-linecap="round"
stroke-linejoin="round"
stroke-width="2"
d="M19 9l-7 7-7-7"/>

</svg>

</span>

</summary>

<div class="px-5 pb-5 text-gray-600 leading-relaxed border-t border-gray-100">

<p class="pt-4">
{{ $faq['answer'] ?? '' }}
</p>

</div>

</details>

@endforeach

</div>

@endif
