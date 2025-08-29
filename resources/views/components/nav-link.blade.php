@props(['routeName'])

<a
    {{ $attributes->merge([
        'class' =>
            // include a leading space before the conditional class so Tailwind classes don't run together
            'block py-2 px-3 rounded-sm md:bg-transparent' . (request()->routeIs($routeName) ? ' text-blue-700' : ' text-black'),
    ]) }}>{{ $slot }}</a>
