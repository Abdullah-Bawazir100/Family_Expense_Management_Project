<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonalSpending_Request;
use App\Models\PersonalSpending;
use Illuminate\Support\Facades\Auth;

class PersonalSpendingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // الأب فقط يستطيع الحذف
        $this->middleware('father.only')->only('destroy');
    }

    /**
     * عرض كل المصروفات الشخصية
     */
    public function index()
    {
        $spendings = PersonalSpending::with('user')
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('personal_spending.index', compact('spendings'));
    }

    /**
     * صفحة إضافة مصروف شخصي
     */
    public function create()
    {
        // لا حاجة لتمرير أي متغيرات أخرى
        return view('personal_spending.create');
    }

    /**
     * تخزين مصروف شخصي جديد
     */
    public function store(PersonalSpending_Request $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        PersonalSpending::create($data);

        return redirect()
            ->route('personal_spending.index')
            ->with('success', 'تمت إضافة المصروف الشخصي بنجاح.');
    }

    /**
     * عرض مصروف شخصي معين
     */
    public function show(PersonalSpending $personalSpending)
    {
        return view('personal_spending.show', compact('personalSpending'));
    }

    /**
     * صفحة تعديل مصروف شخصي
     */
    public function edit(PersonalSpending $personalSpending)
    {
        // الابن/الأم يمكنهم تعديل فقط سجلاتهم، الأب يمكنه تعديل الجميع
        if (Auth::user()->role !== 'father' && $personalSpending->user_id !== Auth::id()) {
            abort(403, 'غير مسموح لك بتعديل هذا السجل.');
        }

        return view('personal_spending.edit', compact('personalSpending'));
    }

    /**
     * تحديث مصروف شخصي
     */
    public function update(PersonalSpending_Request $request, PersonalSpending $personalSpending)
    {
        // الابن/الأم يمكنهم تعديل فقط سجلاتهم
        if (Auth::user()->role !== 'father' && $personalSpending->user_id !== Auth::id()) {
            abort(403, 'غير مسموح لك بتحديث هذا السجل.');
        }

        $personalSpending->update($request->validated());

        return redirect()
            ->route('personal_spending.index')
            ->with('success', 'تم تحديث المصروف الشخصي بنجاح.');
    }

    /**
     * حذف مصروف شخصي (الأب فقط)
     */
    public function destroy(PersonalSpending $personalSpending)
    {
        // الأب فقط (تم التعامل به في Middleware)
        $personalSpending->delete();

        return redirect()
            ->route('personal_spending.index')
            ->with('success', 'تم حذف المصروف الشخصي بنجاح.');
    }
}
