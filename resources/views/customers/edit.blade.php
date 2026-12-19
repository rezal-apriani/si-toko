<x-layouts.app title="Ubah Pelanggan">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('customers.update', $customer) }}" novalidate>
                @csrf
                @method('PUT')

                @include('customers._form')
            </form>
        </div>
    </div>
</x-layouts.app>