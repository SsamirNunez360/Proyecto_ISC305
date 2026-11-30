import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import {
  Noticia,
  Evento,
  Docente,
  Asignatura,
  PaginatedResponse,
  LoginRequest,
  LoginResponse,
  AuthUser,
} from '../models/models';

@Injectable({ providedIn: 'root' })
export class ApiService {
  private readonly base = 'http://127.0.0.1:8000/api';

  constructor(private http: HttpClient) {}

  // ── Noticias ──────────────────────────────────────────────────────────────
  getNoticias(page = 1): Observable<PaginatedResponse<Noticia>> {
    return this.http.get<PaginatedResponse<Noticia>>(
      `${this.base}/noticias?page=${page}`
    );
  }

  getNoticia(id: number): Observable<Noticia> {
    return this.http.get<Noticia>(`${this.base}/noticias/${id}`);
  }

  crearNoticia(data: Partial<Noticia>): Observable<Noticia> {
    return this.http.post<Noticia>(`${this.base}/noticias`, data);
  }

  actualizarNoticia(id: number, data: Partial<Noticia>): Observable<Noticia> {
    return this.http.put<Noticia>(`${this.base}/noticias/${id}`, data);
  }

  eliminarNoticia(id: number): Observable<void> {
    return this.http.delete<void>(`${this.base}/noticias/${id}`);
  }

  // ── Eventos ───────────────────────────────────────────────────────────────
  getEventos(page = 1): Observable<PaginatedResponse<Evento>> {
    return this.http.get<PaginatedResponse<Evento>>(
      `${this.base}/eventos?page=${page}`
    );
  }

  getEvento(id: number): Observable<Evento> {
    return this.http.get<Evento>(`${this.base}/eventos/${id}`);
  }

  crearEvento(data: Partial<Evento>): Observable<Evento> {
    return this.http.post<Evento>(`${this.base}/eventos`, data);
  }

  actualizarEvento(id: number, data: Partial<Evento>): Observable<Evento> {
    return this.http.put<Evento>(`${this.base}/eventos/${id}`, data);
  }

  eliminarEvento(id: number): Observable<void> {
    return this.http.delete<void>(`${this.base}/eventos/${id}`);
  }

  // ── Docentes ──────────────────────────────────────────────────────────────
  getDocentes(page = 1): Observable<PaginatedResponse<Docente>> {
    return this.http.get<PaginatedResponse<Docente>>(
      `${this.base}/docentes?page=${page}`
    );
  }

  getDocente(id: number): Observable<Docente> {
    return this.http.get<Docente>(`${this.base}/docentes/${id}`);
  }

  crearDocente(data: Partial<Docente>): Observable<Docente> {
    return this.http.post<Docente>(`${this.base}/docentes`, data);
  }

  actualizarDocente(id: number, data: Partial<Docente>): Observable<Docente> {
    return this.http.put<Docente>(`${this.base}/docentes/${id}`, data);
  }

  eliminarDocente(id: number): Observable<void> {
    return this.http.delete<void>(`${this.base}/docentes/${id}`);
  }

  // ── Asignaturas ───────────────────────────────────────────────────────────
  getAsignaturas(page = 1): Observable<PaginatedResponse<Asignatura>> {
    return this.http.get<PaginatedResponse<Asignatura>>(
      `${this.base}/asignaturas?page=${page}`
    );
  }

  getAsignatura(id: number): Observable<Asignatura> {
    return this.http.get<Asignatura>(`${this.base}/asignaturas/${id}`);
  }

  crearAsignatura(data: Partial<Asignatura>): Observable<Asignatura> {
    return this.http.post<Asignatura>(`${this.base}/asignaturas`, data);
  }

  actualizarAsignatura(
    id: number,
    data: Partial<Asignatura>
  ): Observable<Asignatura> {
    return this.http.put<Asignatura>(`${this.base}/asignaturas/${id}`, data);
  }

  eliminarAsignatura(id: number): Observable<void> {
    return this.http.delete<void>(`${this.base}/asignaturas/${id}`);
  }

  // ── Auth ──────────────────────────────────────────────────────────────────
  login(credentials: LoginRequest): Observable<LoginResponse> {
    return this.http.post<LoginResponse>(`${this.base}/login`, credentials);
  }

  logout(): Observable<void> {
    return this.http.post<void>(`${this.base}/logout`, {});
  }

  me(): Observable<AuthUser> {
    return this.http.get<AuthUser>(`${this.base}/me`);
  }
}
