<div class="card mb-xl-5">
    <div class="card-header cursor-pointer">
        <div class="card-title m-0">
            <h3 class="fw-bold m-0">{{ $title }}</h3>
        </div>
        <x-table.assign-btn  
            :allData="$allPractitionerData"  :dataName="$title" :serviceId="$serviceId ?? ''" :routeName="$routeName"
        /> 
    </div>
    <div class="card-body p-9">        
            <table class="table">
                @foreach ($listHeaders as $item)
                    <th @if ($item['is_sort']) data-col="{{ $item['column'] }}" @endif
                        class="max-w-125px
                        @if(isset($item['permission'])) @cannot($item['permission']) hidden @endcan @endif {{-- check permission for activate column --}}
                            @if ($item['is_sort']) th-sort cursor-pointer sorting
                                @if (request()->get('sort_by') == $item['column'])
                                    @if (request()->get('order_by') == 'desc')
                                        sorting_desc
                                    @else
                                        sorting_asc @endif
                                    @else
                                        sorting_desc
                                    @endif
                                @endif"
                            >
                            {{ $item['title'] }}
                    </th>
                @endforeach
                <tbody>
                    @foreach ($lists as $key => $practitioner)
                        <tr>
                            <td>
                                <div class="flex flex-row items-center">
                                    @if (isset($practitioner->img_src))
                                        <div
                                            class="min-w-[40px] min-h-[40px] rounded-full bg-slate-100 border-2 border-slate-300 overflow-hidden">
                                            <img class="w-[40px] h-[40px] object-contain" src="{{ asset($practitioner->img_src) }}"
                                                alt="image">
                                        </div>
                                    @else
                                        <div
                                            class="min-w-[40px] min-h-[40px] rounded-full border-2 bg-red-400 border-red-700 !text-center p-1">
                                            <span class="block text-3xl text-red-700">{{ $practitioner->name[0] }}</span>
                                        </div>
                                    @endif
                                    <a href="{{ route('admin.practitioners.show', $practitioner->id) }}"
                                        class="ml-2 underline">{{ $practitioner->name ?? '--'}}</a>
                                </div>
                            </td>
                            <td>{{ $practitioner->email ?? '--' }}</td>
                            <td>{{ $practitioner->phone ?? '--'}}</td>
                            <td>{{ $practitioner->created_at?->format('d M Y, h:i a') ?? '--'}}</td>
                            <td>
                                <form action="{{ route($routeName . '.delete', [$serviceId, $practitioner->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm show_confirm_delete">
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                fill="none">
                                                <path
                                                    d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                    fill="currentColor"></path>
                                                <path opacity="0.5"
                                                    d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                    fill="currentColor"></path>
                                                <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                    fill="currentColor"></path>
                                            </svg>
                                        </span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
</div>
