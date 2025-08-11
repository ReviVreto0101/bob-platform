<button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
    aria-expanded="false">
    <img src="{{ session('lang', 'al') === 'al' ? '/assets/images/albania-flag.svg' : '/assets/images/flag/usa-flag.svg' }}"
        alt="flag">
</button>
<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">

    <li>

        <a class="dropdown-item" href="#"
            onclick="event.preventDefault(); document.getElementById('change-locale-al').submit();">
            <img src="/assets/images/albania-flag.svg" alt="flag"> Albania
        </a>
        <form id="change-locale-al" action="{{ route('sites.language.change') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="lang" value="al">
        </form>
    </li>
    <li>
        <a class="dropdown-item" href="#"
            onclick="event.preventDefault(); document.getElementById('change-locale-en').submit();">
            <img src="/assets/images/flag/usa-flag.svg" alt="another flag"> English
        </a>
        <form id="change-locale-en" action="{{ route('sites.language.change') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="lang" value="en">
        </form>
    </li>
</ul>