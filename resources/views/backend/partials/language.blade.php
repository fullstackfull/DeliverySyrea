<button class="btn  dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    @if (app()->getLocale() == 'en')
    <i class="flag-icon flag-icon-us"></i> {{ __('levels.english') }}

    @elseif(app()->getLocale() == 'ar')
    <i class="flag-icon flag-icon-sa"></i> {{ __('levels.arabic') }}

    @endif
</button>
<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
    <a class="dropdown-item" href="{{ route('setlocalization', 'en') }}"> <i class="flag-icon flag-icon-us"></i>
        {{ __('levels.english') }}</a>

        <a class="dropdown-item" href="{{ route('setlocalization', 'ar') }}"> <i class="flag-icon flag-icon-sa"></i>
        {{ __('levels.arabic') }}</a>




    </div>