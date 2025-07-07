@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="mb-0 text-primary font-weight-bold">Payment Methods</h1>
        </div>
        <div class="row">
            <div class="col-3 offset-1">
                <form action="{{ route('createPayment') }}" method="post">
                    @csrf
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="p-3">
                                <div class="mb-3">
                                    Account Number
                                    <input type="text" name="accountNumber" placeholder="Account number.."
                                        class="form-control" value="{{ old('accountNumber') }}">
                                    @error('accountNumber')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    Account Name
                                    <input type="text" name="accountName" placeholder="Account name.."
                                        class="form-control" value="{{ old('accountName') }}">
                                    @error('accountName')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    Account Type
                                    <input type="text" name="accountType" placeholder="Account type.."
                                        class="form-control" value="{{ old('accountName') }}">
                                    @error('accountType')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="">
                                    <input type="submit" class="btn btn-outline-primary mt-1" value="Create">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>


            </div>
            <div class="col-6">
                <table class="table table-hover shadow-sm">
                    <thead class="thead">
                        <tr class="bg-primary text-white">
                            <th scope="col">ID</th>
                            <th scope="col">Account Number</th>
                            <th scope="col">Account Name</th>
                            <th scope="col">Account Type</th>
                            <th scope="col">Created at</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $item)
                            <tr>
                                <th scope="row">{{ $item->id }}</th>
                                <td>{{ $item->account_number }}</td>
                                <td>{{ $item->account_name }}</td>
                                <td>{{ $item->account_type }}</td>
                                <td>{{ $item->created_at->format('j-F-Y') }}</td>
                                <td>
                                    <a href="{{ route('editPaymentPage', $item->id) }}"
                                        class=" btn btn-sm btn-outline-primary"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="{{ route('deletePayment', $item->id) }}"
                                        class=" btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <span class=" d-flex justify-content-center"> {{ $accounts->links() }}</span>
            </div>
        </div>
    </div>
@endsection
