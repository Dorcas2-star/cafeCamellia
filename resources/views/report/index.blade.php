@extends('layouts.app')

@section('title', 'Report')

@section('content')
    <!-- Hero Section -->
    <header class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-2xl md:text-2xl font-bold mb-4">Coffee Camellia Report</h1>
            
            <form action="{{route('report')}}" method="get" class="flex flex-row justify-center gap-10">
                <div>
                    <h1>Filter by Post</h1>
                    @include('partials.post-select', ['id' => 'postId'])
                </div>
             <div class="mt-8">
                 <button class="bg-amber-500 text-white w-[150px] p-1 rounded-md">Filter</button>
             </div>
            </form>
        </div>
        
  <section class="px-4 py-8 mt-10 bg-white">
    <div class="container mx-auto">
        <div class="flex flex-row justify-between items-center mb-10 ml-[550px]">
            <button class="bg-amber-500 text-white w-[150px] p-1 rounded-md" id="print">Print Report</button>
        </div>
        @include('partials.candidates-table', ['candidates' => $result, 'showActions' => false])
    </div>
  </section>

    </header>
@endsection

@push('scripts')
<script>
    let print = document.getElementById("print")
    print.addEventListener("click",()=>{
        window.print()
    })
</script>
@endpush
