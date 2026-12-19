<x-layouts.app title="Tambah Pelanggan">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('customers.store') }}" novalidate>
                @csrf

                @include('customers._form')
            </form>
        </div>
    </div>
</x-layouts.app>