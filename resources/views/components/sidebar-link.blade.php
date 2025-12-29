@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'sidebar-link-hover group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 ' .
    ($active
        ? 'bg-indigo-600 text-white shadow-lg'
        : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-600 hover:shadow-md')
]) }}>
    {{ $slot }}
</a>
