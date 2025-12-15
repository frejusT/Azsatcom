{{-- <div class="inline-block relative" x-data ="{ open: true }" >
  <input @click.away = "{open = false; @this.resetIndex();}" @click="{open= true}" type="text" placeholder="Search..." class="bg-gray-200 text-gray-700 border-2 focus:outline-none px-2 py-1 rounded-full mr-3 w-56" wire:model="query"> --}}
  {{-- <svg class="w-5 h-5 text-gray-500 absolute top-0 right-0 mr-5 mt-2" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
  </svg> --}}
  {{-- <link rel="icon" href="{{ url('icons8_calendar.ico') }}"> --}}
  {{-- <link rel="stylesheet" type="text/css" href="{{ url('css/style.css') }}"> --}}

  {{-- @if (strlen($query)>2)
      <div class="absolute border rounded bg-grey-100 text-md w-56 mt-1" x-show = "open">
          @if(count($clients)>0)
              @foreach ($clients as $index => $job)
                  <p class="p-1 {{ $index == $selectedIndex ? 'text-green-500' : ''}}">{{$job->name}}</p>
              @endforeach
          @else
          <span class="text-red-500 p-1">0 resultat pour {{$query}}</span>
          @endif
      </div>
  @endif
</div> --}}

<div class="row">
  <div class="col-md-8 offset-md-2">
      {{-- <form> --}}
          <div class="input-group">
              <input type="search" wire:model='query' class="form-control form-control-lg"
                  placeholder="Type your Client keywords here...eg: Freud Francklin decodor-number">
              <div class="input-group-append">
                  <button type="submit" class="btn btn-lg btn-default">
                      <i class="fa fa-search"></i>
                  </button>
              </div>
          </div>
      {{-- </form> --}}

      @if (strlen($query) > 2)
          <div class="absolute border rounded bg-grey-100 text-md w-56 mt-1" style="max-height: 300px; overflow-y: auto; width: 100%;">
              @if(count($clients) > 0)
                  @foreach ($clients as $index => $job)
                      <div style="display: flex; align-items: center; justify-content: space-between; padding: 5px; border-bottom: 1px solid #ccc;">
                          <a href="{{ route('create.sale', $job->slug) }}" class="search-intity" style="cursor: pointer; text-align: left; flex-grow: 1;">
                              {{ $job->name . ' ' . $job->prenom . ' ' . $job->slug }}
                          </a>
                          <form id="updateForm" method="GET" action="{{ route('update-aboner', $job->slug) }}" style="margin: 0;">
                              @csrf
                              <button type="submit" class="btn btn-warning" style="margin-left: 10px;">
                                  <i class="fa fa-pencil"></i> Update User Data
                              </button>
                          </form>
                      </div>
                  @endforeach
              @else
                  <span class="text-red p-1">0 result found for {{ $query }}</span>
              @endif
          </div>
      @endif

  </div>
</div>