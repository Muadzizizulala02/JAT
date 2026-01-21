@props(['type', 'title', 'items', 'icon' => null, 'customIcon' => null])

{{-- Reusable component for displaying analysis sections (strengths, improvements, skill gaps) --}}
@php
    $isStrength = $type === 'strength';
    $isImprovement = $type === 'improvement';
    $isSkillGap = $type === 'skill_gap' || $type === 'skill-gap';

    $bgColor = $isStrength ? 'from-green-50 to-emerald-50' : ($isImprovement ? 'from-blue-50 to-indigo-50' : 'from-orange-50 to-amber-50');
    $borderColor = $isStrength ? 'border-green-200' : ($isImprovement ? 'border-blue-200' : 'border-orange-200');
    $textColor = $isStrength ? 'text-green-800' : ($isImprovement ? 'text-blue-800' : 'text-orange-800');
    $iconColor = $isStrength ? 'text-green-600' : ($isImprovement ? 'text-blue-600' : 'text-orange-600');
    $dotColor = $isStrength ? 'bg-green-500' : ($isImprovement ? 'bg-blue-500' : 'bg-orange-500');
@endphp

<div class="bg-gradient-to-br {{ $bgColor }} rounded-xl p-6 border border-opacity-20 {{ $borderColor }}">
    <div class="flex items-center mb-4">
        <div class="flex-shrink-0 mr-3">
            @if($icon || $customIcon)
                {!! $customIcon ?? $icon !!}
            @else
                {{-- Default icons based on type --}}
                @if($isStrength)
                    <svg class="w-6 h-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                @elseif($isImprovement)
                    <svg class="w-6 h-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                @else
                    <svg class="w-6 h-6 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                @endif
            @endif
        </div>
        <h3 class="text-lg font-bold {{ $textColor }}">
            {{ $title }}
        </h3>
    </div>

    @if(!empty($items) && count($items) > 0)
        <div class="space-y-3">
            @foreach($items as $item)
                <div class="flex items-start">
                    <span class="flex-shrink-0 w-2 h-2 rounded-full mt-2 mr-3 {{ $dotColor }}"></span>
                    <p class="text-gray-700 leading-relaxed">{{ $item }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 italic">No items found</p>
    @endif
</div>