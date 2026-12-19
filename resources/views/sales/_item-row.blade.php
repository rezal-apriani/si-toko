
<tr class="item-row">
    <td>
        <select
            name="items[{{ $index }}][product_id]"
            @class([
                'form-select',
                'product-select',
                'is-invalid' => $errors->has("items.$index.product_id"),
            ])
            required
        >
            <option value="">Pilih barang...</option>

            @foreach ($products as $product)
                <option
                    value="{{ $product->id }}"
                    data-price="{{ $product->price }}"
                    data-stock="{{ $product->stock }}"
                    @selected(
                        (string) ($row['product_id'] ?? '') === (string) $product->id
                    )
                >
                    {{ $product->code }} - {{ $product->name }}
                    (stok {{ $product->stock }})
                </option>
            @endforeach
        </select>

        @error("items.$index.product_id")
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </td>

    <td>
        <input
            type="number"
            name="items[{{ $index }}][quantity]"
            value="{{ $row['quantity'] ?? 1 }}"
            min="1"
            @class([
                'form-control',
                'quantity-input',
                'is-invalid' => $errors->has("items.$index.quantity"),
            ])
            required
        >

        @error("items.$index.quantity")
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </td>

    <td class="text-end text-nowrap price-cell">
        Rp 0
    </td>

    <td class="text-end text-nowrap subtotal-cell">
        Rp 0
    </td>

    <td class="text-end">
        <button
            type="button"
            class="btn btn-sm btn-outline-danger remove-item"
            title="Hapus baris"
        >
            <i class="bi bi-x-lg"></i>
        </button>
    </td>
</tr>
