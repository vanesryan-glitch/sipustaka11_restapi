<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // GET /api/loans - semua peminjaman
    public function index()
    {
        return response()->json(
            Loan::with(['book:id,judul', 'user:id,name'])->latest()->get()
        );
    }

    // POST /api/loans - pinjam buku (user_id diisi otomatis dari token)
    public function store(StoreLoanRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'Dipinjam';

        $loan = $request->user()->loans()->create($data);

        return response()->json($loan->load(['book:id,judul', 'user:id,name']), 201);
    }

    // GET /api/loans/{id}
    public function show($id)
    {
        return response()->json($this->findLoan($id));
    }

    // PATCH /api/loans/{id} - hanya pemilik
    public function update(UpdateLoanRequest $request, $id)
    {
        $loan = $this->findOwnedLoan($request, $id);
        $loan->update($request->validated());

        return response()->json($loan->load(['book:id,judul', 'user:id,name']));
    }

    // DELETE /api/loans/{id} - hanya pemilik
    public function destroy(Request $request, $id)
    {
        $this->findOwnedLoan($request, $id)->delete();

        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }

    private function findLoan($id)
    {
        $loan = Loan::with(['book:id,judul', 'user:id,name'])->find($id);

        if (! $loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        return $loan;
    }

    // Hanya pemilik peminjaman yang boleh lanjut
    private function findOwnedLoan(Request $request, $id)
    {
        $loan = $this->findLoan($id);

        if ($loan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah peminjaman ini');
        }

        return $loan;
    }
}
