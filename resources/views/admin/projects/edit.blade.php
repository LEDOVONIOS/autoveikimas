<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit project</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="space-y-4">
                        @csrf

                        <div>
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $project->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <x-input-label for="ga4_property_id" value="GA4 property ID (optional)" />
                                <x-text-input id="ga4_property_id" name="ga4_property_id" type="text" class="mt-1 block w-full" :value="old('ga4_property_id', $project->ga4_property_id)" />
                                <x-input-error class="mt-2" :messages="$errors->get('ga4_property_id')" />
                            </div>
                            <div>
                                <x-input-label for="gsc_site_url" value="GSC site URL (optional)" />
                                <x-text-input id="gsc_site_url" name="gsc_site_url" type="text" class="mt-1 block w-full" :value="old('gsc_site_url', $project->gsc_site_url)" />
                                <x-input-error class="mt-2" :messages="$errors->get('gsc_site_url')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <x-input-label for="google_ads_customer_id" value="Google Ads customer ID (optional)" />
                                <x-text-input id="google_ads_customer_id" name="google_ads_customer_id" type="text" class="mt-1 block w-full" :value="old('google_ads_customer_id', $project->google_ads_customer_id)" />
                                <x-input-error class="mt-2" :messages="$errors->get('google_ads_customer_id')" />
                            </div>
                            <div>
                                <x-input-label for="keyword_com_report_url" value="Keyword.com report URL (optional)" />
                                <x-text-input id="keyword_com_report_url" name="keyword_com_report_url" type="text" class="mt-1 block w-full" :value="old('keyword_com_report_url', $project->keyword_com_report_url)" />
                                <x-input-error class="mt-2" :messages="$errors->get('keyword_com_report_url')" />
                            </div>
                        </div>

                        <div class="rounded-md bg-gray-50 p-4">
                            <div class="text-sm font-semibold text-gray-700">Toggles</div>
                            <div class="mt-3 space-y-3">
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="show_sales_section" value="1" class="rounded border-gray-300" @checked(old('show_sales_section', $project->show_sales_section))>
                                    <span class="text-sm text-gray-700">Show sales section</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="enable_google_ads" value="1" class="rounded border-gray-300" @checked(old('enable_google_ads', $project->enable_google_ads))>
                                    <span class="text-sm text-gray-700">Enable Google Ads</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="enable_keyword_com" value="1" class="rounded border-gray-300" @checked(old('enable_keyword_com', $project->enable_keyword_com))>
                                    <span class="text-sm text-gray-700">Enable Keyword.com</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.projects.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back</a>
                            <x-primary-button>Save</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

