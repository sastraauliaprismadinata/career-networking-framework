<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $keyword  = trim((string) $request->query('q', ''));
        $skillId  = $request->query('skill_id');
        $onlyOpen = $request->boolean('open');

        $candidates = DB::table('student_profiles as sp')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('u.status_akun', 'Active')
            ->when($onlyOpen, fn ($q) => $q->where('sp.is_available', true))
            ->when($keyword !== '', fn ($q) => $q->where('u.name', 'ILIKE', "%{$keyword}%"))
            ->when($skillId, function ($q) use ($skillId) {
                $q->whereExists(function ($sub) use ($skillId) {
                    $sub->select(DB::raw(1))
                        ->from('portfolios as p')
                        ->join('portfolio_skill as ps', 'ps.portfolio_id', '=', 'p.id')
                        ->whereColumn('p.user_id', 'sp.user_id')
                        ->where('ps.skill_id', $skillId);
                });
            })
            ->select('sp.id', 'sp.user_id', 'u.name', 'sp.angkatan', 'sp.bio', 'sp.is_available')
            ->orderBy('u.name')
            ->paginate(10)
            ->withQueryString();

        // Skill tiap kandidat di halaman ini, diambil lewat portofolionya
        $skillsByStudent = DB::table('portfolios as p')
            ->join('portfolio_skill as ps', 'ps.portfolio_id', '=', 'p.id')
            ->join('skills as s', 's.id', '=', 'ps.skill_id')
            ->whereIn('p.user_id', $candidates->pluck('user_id'))
            ->select('p.user_id', 's.nama_skill')
            ->distinct()
            ->get()
            ->groupBy('user_id');

        $skills = DB::table('skills')->orderBy('nama_skill')->get();

        return view('hr.candidates.index', compact(
            'candidates', 'skillsByStudent', 'skills', 'keyword', 'skillId', 'onlyOpen'
        ));
    }

    public function show($id)
    {
    $candidate = DB::table('student_profiles as sp')
        ->join('users as u', 'u.id', '=', 'sp.user_id')
        ->where('sp.id', $id)
        ->where('u.status_akun', 'Active')
        ->select('sp.id', 'sp.user_id', 'u.name', 'sp.angkatan', 'sp.bio', 'sp.is_available')
        ->first();

    abort_if(! $candidate, 404);

    $portfolios = DB::table('portfolios as p')
        ->join('experience_categories as ec', 'ec.id', '=', 'p.experience_category_id')
        ->where('p.user_id', $candidate->user_id)
        ->select('p.id', 'p.judul', 'p.deskripsi', 'p.tahun', 'ec.nama_kategori')
        ->orderByDesc('p.tahun')
        ->get();

    $portfolioIds = $portfolios->pluck('id');

    $skillsByPortfolio = DB::table('portfolio_skill as ps')
        ->join('skills as s', 's.id', '=', 'ps.skill_id')
        ->whereIn('ps.portfolio_id', $portfolioIds)
        ->select('ps.portfolio_id', 's.nama_skill')
        ->get()
        ->groupBy('portfolio_id');

    $attachmentsByPortfolio = DB::table('portfolio_attachments')
        ->whereIn('portfolio_id', $portfolioIds)
        ->get()
        ->groupBy('portfolio_id');

    $hrId = DB::table('hr_profiles')->where('user_id', Auth::id())->value('id');
    $lists = DB::table('shortlist_lists')->where('hr_id', $hrId)->orderBy('nama_shortlist')->get();


    return view('hr.candidates.show', compact(
        'candidate', 'portfolios', 'skillsByPortfolio', 'attachmentsByPortfolio', 'lists'
    ));
    }
}