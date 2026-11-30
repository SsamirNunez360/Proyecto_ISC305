// Noticia
export interface Noticia {
  id: number;
  user_id: number;
  titulo: string;
  resumen: string;
  contenido: string;
  categoria: string;
  imagen_url: string | null;
  destacada: boolean;
  fecha_publicacion: string; // ISO date string
  created_at: string;
  updated_at: string;
}

// Evento
export interface Evento {
  id: number;
  user_id: number;
  titulo: string;
  descripcion: string;
  fecha: string; // ISO date string
  hora: string;
  lugar: string;
  categoria: string;
  imagen_url: string | null;
  created_at: string;
  updated_at: string;
}

// Docente
export interface Docente {
  id: number;
  nombre: string;
  correo: string;
  titulo: string;
  cubiculo: string;
  horario_atencion: string;
  foto_url: string | null;
  created_at: string;
  updated_at: string;
}

// Asignatura
export interface Asignatura {
  id: number;
  codigo: string;
  nombre: string;
  uv: number;
  periodo: string;
  requisitos: string;
  descripcion: string;
  created_at: string;
  updated_at: string;
}

// Respuesta paginada de Laravel
export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

// Auth
export interface LoginRequest {
  email: string;
  password: string;
}

export interface AuthUser {
  id: number;
  name: string;
  email: string;
  rol_id: number;
  rol: string;
}

export interface LoginResponse {
  message: string;
  access_token: string;
  token_type: string;
  user: AuthUser;
}

export interface MeResponse {
  user: AuthUser;
}
