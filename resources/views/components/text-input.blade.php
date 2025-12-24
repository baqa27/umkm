@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full px-4 py-3 border-gray-200 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 focus:bg-white rounded-xl shadow-sm transition duration-200']) }}>
