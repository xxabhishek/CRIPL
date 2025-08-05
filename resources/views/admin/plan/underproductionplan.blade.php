{{-- @extends('layouts.structure')

@section('content')
    <div class="container">
        <h2 class="text-center mb-4">Under Production Plan</h2>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('plans.underProduction', $plan->id) }}" method="POST">
            @csrf
            @method('POST')
            <div class="form-group">
                <label for="under_prod_remark">Remark</label>
                <textarea name="under_prod_remark" id="under_prod_remark" class="form-control">{{ old('under_prod_remark', $plan->under_prod_remark) }}</textarea>
            </div>
            @foreach ($plan->processes as $process)
                @if ($process->process_type === 'crs')
                    @foreach ($process->crsCuts as $cut)
                        <div class="form-group">
                            <h5>CRS Cut (ID: {{ $cut->id }})</h5>
                            <input type="hidden" name="cut_id[]" value="{{ $cut->id }}">
                            <input type="hidden" name="qty[]" value="{{ $cut->quantity }}">
                            <label>Current Quantity</label>
                            <input type="number" name="prod_qty[]"
                                value="{{ old('prod_qty.' . $loop->index, $cut->prod_qty ?? 0) }}" class="form-control"
                                min="0" step="1">
                            <label>Current Weight (TON)</label>
                            <input type="number" name="current_weight[]"
                                value="{{ old('current_weight.' . $loop->index, $cut->current_weight ?? 0) }}"
                                class="form-control" min="0" step="0.001">
                            <label>Balance Weight (TON)</label>
                            <input type="number" name="bal_weight[]"
                                value="{{ old('bal_weight.' . $loop->index, $cut->bal_weight ?? 0) }}" class="form-control"
                                min="0" step="0.001">
                            <input type="hidden" name="hiddenbal_weight[]"
                                value="{{ old('hiddenbal_weight.' . $loop->index, $cut->bal_weight ?? 0) }}">
                        </div>
                    @endforeach
                @else
                    @foreach ($process->ctlCuts as $cut)
                        <div class="form-group">
                            <h5>CTL Cut (ID: {{ $cut->id }})</h5>
                            <input type="hidden" name="cut_id[]" value="{{ $cut->id }}">
                            <input type="hidden" name="qty[]" value="{{ $cut->quantity }}">
                            <label>Current Quantity</label>
                            <input type="number" name="prod_qty[]"
                                value="{{ old('prod_qty.' . $loop->index, $cut->prod_qty ?? 0) }}" class="form-control"
                                min="0" step="1">
                            <label>Current Weight (TON)</label>
                            <input type="number" name="current_weight[]"
                                value="{{ old('current_weight.' . $loop->index, $cut->current_weight ?? 0) }}"
                                class="form-control" min="0" step="0.001">
                            <label>Balance Weight (TON)</label>
                            <input type="number" name="bal_weight[]"
                                value="{{ old('bal_weight.' . $loop->index, $cut->bal_weight ?? 0) }}" class="form-control"
                                min="0" step="0.001">
                            <input type="hidden" name="hiddenbal_weight[]"
                                value="{{ old('hiddenbal_weight.' . $loop->index, $cut->bal_weight ?? 0) }}">
                        </div>
                    @endforeach
                @endif
            @endforeach
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
@endsection --}}
