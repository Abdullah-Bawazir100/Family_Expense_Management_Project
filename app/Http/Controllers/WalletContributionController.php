<?php

namespace App\Http\Controllers;

use App\Http\Requests\WalletContribution_Request;
use App\Models\WalletContribution;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class WalletContributionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // فقط الأب يمكنه حذف Contributions
        $this->middleware('father.only')->only('destroy');
    }

    public function index()
    {
        // تحقق مما إذا كان يجب عرض جميع المساهمات
        $showAll = request()->query('all') == 1;

        if ($showAll) {
            $contributions = WalletContribution::with('user')
                ->orderBy('date', 'desc')
                ->paginate(10);

            $totalAmount = WalletContribution::sum('amount');

            return view('wallet_contributions.index', compact('contributions', 'totalAmount', 'showAll'));
        }

        // عرض المساهمات الخاصة بالمستخدم فقط
        $contributions = WalletContribution::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('wallet_contributions.index', compact('contributions', 'showAll'));
    }


    public function create()
    {
        return view('wallet_contributions.create');
    }

    public function store(WalletContribution_Request $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id(); // المستخدم الحالي هو من أنشأ contribution

        WalletContribution::create($data);

        return redirect()
            ->route('wallet_contributions.index')
            ->with('success', 'Contribution added successfully.');
    }

    public function show(WalletContribution $walletContribution)
    {
        return view('wallet_contributions.show', compact('walletContribution'));
    }

    public function edit(WalletContribution $walletContribution)
    {
        // السماح بالتحرير فقط إذا كان المستخدم الأب أو صاحب السجل
        if (Auth::user()->role !== 'father' && $walletContribution->user_id !== Auth::id()) {
            abort(403, 'You are not allowed to edit this contribution.');
        }

        return view('wallet_contributions.edit', compact('walletContribution'));
    }

    public function update(WalletContribution_Request $request, WalletContribution $walletContribution)
    {
        // السماح بالتحديث فقط إذا كان المستخدم الأب أو صاحب السجل
        if (Auth::user()->role !== 'father' && $walletContribution->user_id !== Auth::id()) {
            abort(403, 'You are not allowed to update this contribution.');
        }

        $walletContribution->update($request->validated());

        return redirect()
            ->route('wallet_contributions.index')
            ->with('success', 'Contribution updated successfully.');
    }

    public function destroy(WalletContribution $walletContribution)
    {
        // الأب فقط يستطيع الحذف، تم التحقق منه في middleware
        $walletContribution->delete();

        return redirect()
            ->route('wallet_contributions.index')
            ->with('success', 'Contribution deleted successfully.');
    }
    public function allFamilyContributions()
    {
        // جلب جميع المساهمات مع المستخدم
        $contributions = WalletContribution::with('user')
            ->orderBy('date', 'desc')
            ->paginate(10);

        // حساب مجموع جميع المساهمات
        $totalAmount = $contributions->sum('amount');

        return view('wallet_contributions.all_family', compact('contributions', 'totalAmount'));
    }



}
