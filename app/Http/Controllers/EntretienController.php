<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreEntretienRequest;
use App\Http\Requests\UpdateEntretienRequest;
use App\Models\Candidature;
use App\Models\Entretien;
use Illuminate\Http\Request;

class EntretienController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Entretien::class);

        $query = Entretien::whereHas('candidature', function ($q) {
            $q->where('user_id', auth()->id());
        })->with('candidature');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('resultat')) {
            $query->where('resultat', $request->resultat);
        }

        $entretiens = $query->latest('date_entretien')->get();

        return view('entretiens.index', compact('entretiens'));
    }

    public function store(
        StoreEntretienRequest $request,
        Candidature $candidature
    ) {
        $this->authorize('update', $candidature);

        $candidature->entretiens()->create(
            $request->validated()
        );

        return redirect()
            ->route('candidatures.show', $candidature)
            ->with('success', 'Entretien ajouté.');
    }

    public function edit(Entretien $entretien)
    {
        $this->authorize('update', $entretien);

        return view('entretiens.edit', compact('entretien'));
    }

    public function update(
        UpdateEntretienRequest $request,
        Entretien $entretien
    ) {
        $this->authorize('update', $entretien);

        $entretien->update(
            $request->validated()
        );

        return redirect()
            ->route(
                'candidatures.show',
                $entretien->candidature
            )
            ->with('success', 'Entretien modifié.');
    }

    public function destroy(Entretien $entretien)
    {
        $this->authorize('delete', $entretien);

        $candidature = $entretien->candidature;

        $entretien->delete();

        return redirect()
            ->route('candidatures.show', $candidature)
            ->with('success', 'Entretien supprimé.');
    }
}