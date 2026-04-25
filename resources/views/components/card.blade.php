<div>
    <!-- Be present above all else. - Naval Ravikant -->
    <div class="card {{ $attr }}">
        {{ $beforeBody }}
        <div class="card-body">
            <h5 class="card-title">{{ $title }}</h5>
            <p class="card-text">
                {{ $slot }}
            </p>
        </div>
    </div>
</div>
