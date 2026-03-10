<x-app-layout>
    <x-slot name="title">Setări Firmă</x-slot>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:16px;">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="card">
                    <div class="card-header"><div class="card-title">Date Firmă</div></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Denumire Firmă *</label>
                            <input type="text" name="company_name" class="form-input"
                                value="{{ old('company_name', $settings->company_name) }}" required
                                placeholder="ex: SC CONSTRUCT SRL">
                            @error('company_name')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">CUI *</label>
                                <input type="text" name="cui" class="form-input"
                                    value="{{ old('cui', $settings->cui) }}" required
                                    placeholder="ex: RO12345678">
                                @error('cui')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nr. Reg. Comerțului</label>
                                <input type="text" name="reg_com" class="form-input"
                                    value="{{ old('reg_com', $settings->reg_com) }}"
                                    placeholder="ex: J16/123/2020">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Adresă Sediu</label>
                            <input type="text" name="address" class="form-input"
                                value="{{ old('address', $settings->address) }}"
                                placeholder="Strada, număr">
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Oraș</label>
                                <input type="text" name="city" class="form-input"
                                    value="{{ old('city', $settings->city) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Județ</label>
                                <input type="text" name="county" class="form-input"
                                    value="{{ old('county', $settings->county) }}">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Telefon Contact</label>
                                <input type="text" name="contact_phone" class="form-input"
                                    value="{{ old('contact_phone', $settings->contact_phone) }}"
                                    placeholder="ex: 0740 000 000">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Contact</label>
                                <input type="email" name="contact_email" class="form-input"
                                    value="{{ old('contact_email', $settings->contact_email) }}"
                                    placeholder="ex: office@firma.ro">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><div class="card-title">Date Bancare</div></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Bancă</label>
                                <input type="text" name="bank_name" class="form-input"
                                    value="{{ old('bank_name', $settings->bank_name) }}"
                                    placeholder="ex: Banca Transilvania">
                            </div>
                            <div class="form-group">
                                <label class="form-label">IBAN</label>
                                <input type="text" name="iban" class="form-input"
                                    value="{{ old('iban', $settings->iban) }}"
                                    placeholder="ex: RO49AAAA1B31007593840000">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><div class="card-title">Persoane Responsabile</div></div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Nume Director General</label>
                                <input type="text" name="director_name" class="form-input"
                                    value="{{ old('director_name', $settings->director_name) }}"
                                    placeholder="Prenume Nume">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nume Responsabil HR</label>
                                <input type="text" name="hr_name" class="form-input"
                                    value="{{ old('hr_name', $settings->hr_name) }}"
                                    placeholder="Prenume Nume">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Coloana dreapta --}}
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="card">
                    <div class="card-header"><div class="card-title">Logo Firmă</div></div>
                    <div class="card-body">
                        @if($settings->logo_path)
                            <div style="margin-bottom:12px;text-align:center;">
                                <img src="{{ Storage::url($settings->logo_path) }}"
                                     alt="Logo"
                                     style="max-height:80px;max-width:100%;object-fit:contain;border:1px solid var(--gray-200);border-radius:8px;padding:8px;">
                            </div>
                        @else
                            <div style="height:80px;border:2px dashed var(--gray-200);border-radius:8px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;color:var(--gray-400);font-size:12px;">
                                Niciun logo încărcat
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="form-label">Încarcă Logo (PNG/JPG)</label>
                            <input type="file" name="logo" class="form-input" accept=".png,.jpg,.jpeg"
                                style="padding:6px;">
                            <div style="font-size:11px;color:var(--gray-400);margin-top:4px;">
                                Max 2MB. Recomandat: fond transparent PNG.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><div class="card-title">Previzualizare Documente</div></div>
                    <div class="card-body" style="font-size:12px;color:var(--gray-500);">
                        <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:8px;padding:12px;font-size:11px;line-height:1.8;">
                            <div style="font-weight:700;font-size:12px;color:var(--gray-900)">
                                {{ $settings->company_name ?? 'DENUMIRE FIRMĂ' }}
                            </div>
                            <div>CUI: {{ $settings->cui ?? '—' }} | {{ $settings->reg_com ?? '—' }}</div>
                            <div>{{ $settings->address ?? '—' }}, {{ $settings->city ?? '—' }}</div>
                            <div>Bancă: {{ $settings->bank_name ?? '—' }}</div>
                            <div>IBAN: {{ $settings->iban ?? '—' }}</div>
                            <div style="margin-top:6px;">Director: <strong>{{ $settings->director_name ?? '—' }}</strong></div>
                            <div>HR: <strong>{{ $settings->hr_name ?? '—' }}</strong></div>
                        </div>
                        <div style="font-size:11px;color:var(--gray-400);margin-top:8px;">
                            Aceste date apar pe toate documentele generate (PDF).
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="justify-content:center;">
                    Salvează Setările
                </button>

            </div>

        </div>
    </form>
</x-app-layout>