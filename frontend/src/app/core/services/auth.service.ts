import { Injectable, signal, computed } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Router } from '@angular/router';
import { tap } from 'rxjs/operators';
import { Observable } from 'rxjs';
import { LoginRequest, LoginResponse, MeResponse, AuthUser } from '../models/models';

const TOKEN_KEY = 'isc_token';
const USER_KEY  = 'isc_user';

@Injectable({ providedIn: 'root' })
export class AuthService {
  private readonly base = 'http://127.0.0.1:8000/api';

  // ── Estado reactivo con signals ──────────────────────────────────────────
  private _token = signal<string | null>(
    typeof localStorage !== 'undefined' ? localStorage.getItem(TOKEN_KEY) : null
  );
  private _user = signal<AuthUser | null>(
    typeof localStorage !== 'undefined'
      ? JSON.parse(localStorage.getItem(USER_KEY) ?? 'null')
      : null
  );

  readonly token   = this._token.asReadonly();
  readonly user    = this._user.asReadonly();
  readonly isLoggedIn = computed(() => !!this._token());
  readonly isAdmin    = computed(() => this._user()?.rol === 'admin');
  readonly isEditor   = computed(
    () => this._user()?.rol === 'admin' || this._user()?.rol === 'editor'
  );

  constructor(private http: HttpClient, private router: Router) {}

  // ── Login ────────────────────────────────────────────────────────────────
  login(credentials: LoginRequest): Observable<LoginResponse> {
    return this.http
      .post<LoginResponse>(`${this.base}/login`, credentials)
      .pipe(
        tap((res) => {
          this._token.set(res.access_token);
          this._user.set(res.user);
          if (typeof localStorage !== 'undefined') {
            localStorage.setItem(TOKEN_KEY, res.access_token);
            localStorage.setItem(USER_KEY, JSON.stringify(res.user));
          }
        })
      );
  }

  // ── Logout ───────────────────────────────────────────────────────────────
  logout(): void {
    // Llama al backend si hay token; ignora errores (token puede estar expirado)
    if (this._token()) {
      this.http.post(`${this.base}/logout`, {}).subscribe({ error: () => {} });
    }
    this._token.set(null);
    this._user.set(null);
    if (typeof localStorage !== 'undefined') {
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem(USER_KEY);
    }
    this.router.navigate(['/login']);
  }

  // ── Verificar sesión actual ───────────────────────────────────────────────
  verificarSesion(): Observable<MeResponse> {
    return this.http.get<MeResponse>(`${this.base}/me`).pipe(
      tap((res) => {
        this._user.set(res.user);
        if (typeof localStorage !== 'undefined') {
          localStorage.setItem(USER_KEY, JSON.stringify(res.user));
        }
      })
    );
  }

  // ── Leer token (para el interceptor) ─────────────────────────────────────
  getToken(): string | null {
    return this._token();
  }
}
