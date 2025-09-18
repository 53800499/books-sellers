<div class="custom-scrollbar overflow-x-auto">
    <table class="w-full table-auto">
        <thead>
            <tr class="border-b justify-center border-gray-200 dark:divide-gray-800 dark:border-gray-800">
                @foreach ($columns as $col)
                    <th class="px-5 py-4 text-center text-xs font-medium text-gray-500 dark:text-gray-400">
                        {{ $col['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-x divide-y divide-gray-200 dark:divide-gray-800">
            @foreach ($items as $idx => $item)
                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-900">
                    @foreach ($columns as $col)
                        <td class="px-5 py-4 text-center whitespace-nowrap">
                            @if (isset($col['render']) && is_callable($col['render']))
                                {!! $col['render']($item, $idx) !!}
                            @else
                                {{ data_get($item, $col['key']) }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
