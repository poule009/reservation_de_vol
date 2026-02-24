{{-- Composant Stepper de réservation --}}
@props(['currentStep' => 1])

@php
    $steps = [
        ['number' => 1, 'label' => 'Informations'],
        ['number' => 2, 'label' => 'Sièges'],
        ['number' => 3, 'label' => 'Paiement'],
        ['number' => 4, 'label' => 'Confirmation'],
    ];
@endphp

<nav aria-label="Progression de la réservation" class="mb-8">
    <ol class="flex items-center justify-center space-x-4">
        @foreach($steps as $step)
            <li class="flex items-center">
                <div class="flex items-center">
                    @if($step['number'] < $currentStep)
                        {{-- Étape complétée --}}
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-500 text-white" aria-label="Étape {{ $step['number'] }} complétée">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    @elseif($step['number'] === $currentStep)
                        {{-- Étape courante --}}
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white ring-4 ring-indigo-200" aria-current="step" aria-label="Étape {{ $step['number'] }} en cours">
                            {{ $step['number'] }}
                        </div>
                    @else
                        {{-- Étape future --}}
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-gray-200 text-gray-500" aria-label="Étape {{ $step['number'] }} à venir">
                            {{ $step['number'] }}
                        </div>
                    @endif
                    <span class="ml-2 text-sm font-medium {{ $step['number'] === $currentStep ? 'text-white' : ($step['number'] < $currentStep ? 'text-green-400' : 'text-gray-400') }}">
                        {{ $step['label'] }}
                    </span>
                </div>
                @if(!$loop->last)
                    <div class="mx-4 w-12 h-0.5 {{ $step['number'] < $currentStep ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
