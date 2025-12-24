<style>
    .team-pagination p{
        color: white !important;
    }
</style>
@foreach($teams as $team)
    <div class="mb-5 col-md-4 col-sm-6">
        <div class="team-profile {{ $loop->iteration == 2 ? 'mar-m-20' : '' }}">
            <img src="{{ asset($team->image ?? 'frontend/assets/img/about/default.png') }}" alt="{{ $team->name }}">
            <div class="mt-4 text-center team-info">
                <h5>{{ $team->name }}</h5>
                <p>{{ $team->designation }}</p>
            </div>
        </div>
    </div>
@endforeach

<div class="mt-2 col-md-12">
    <div class="text-center team-pagination">
        {!! $teams->links('pagination::bootstrap-5') !!}
    </div>
</div>
