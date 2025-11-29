<div class="lg:py-23p py-0">
    <div class="overflow-x-auto hidden lg:block rounded-sm">
        <table class="w-full whitespace-nowrap bg-white dark:bg-gray-2 overflow-hidden">
            <thead>
            <tr class="text-left bg-gray-11 border border-gray-2 dark:bg-gray-2 text-gray-500">
                <th class="pl-10 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('from user id') }}
                </th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('to user id') }}</th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('before balance from') }}</th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('after balance from') }}</th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('before balance to') }}</th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('after balance to') }}</th>
                <th class="px-6 py-4 dm-sans font-medium text-gray-12 xl:text-xl md:text-base text-lg dark:text-gray-2">
                    {{ __('amount') }}</th>
            </tr>

            </thead>

            <tbody>
@foreach($transactions as $transaction)
                <tr class="focus-within:bg-gray-200 border border-gray-2 overflow-hidden">
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">{{$transaction->amount}}</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                    <td class="dark:border-t-gray-2 dark:bg-gray-3 pl-6">
                            <span
                                class="roboto-medium font-medium text-gray-10 xl:text-base text-sm flex items-center dark:text-gray-2">test</span>
                    </td>
                </tr>
@endforeach
            </tbody>
        </table>
    </div>
</div>
