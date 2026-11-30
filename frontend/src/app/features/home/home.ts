import { Component, OnInit } from '@angular/core';
import { CommonModule, DatePipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { ApiService } from '../../core/services/api.service';
import { Noticia, Evento } from '../../core/models/models';

@Component({
  selector: 'app-home',
  imports: [CommonModule, DatePipe, RouterLink],
  templateUrl: './home.html',
  styleUrl: './home.scss',
})
export class Home implements OnInit {
  noticias: Noticia[] = [];
  eventos: Evento[] = [];
  cargandoNoticias = true;
  cargandoEventos = true;
  errorNoticias = false;
  errorEventos = false;

  constructor(private api: ApiService) {}

  ngOnInit(): void {
    this.api.getNoticias(1).subscribe({
      next: (res) => {
        this.noticias = res.data.slice(0, 6);
        this.cargandoNoticias = false;
      },
      error: () => {
        this.errorNoticias = true;
        this.cargandoNoticias = false;
      },
    });

    this.api.getEventos(1).subscribe({
      next: (res) => {
        this.eventos = res.data.slice(0, 4);
        this.cargandoEventos = false;
      },
      error: () => {
        this.errorEventos = true;
        this.cargandoEventos = false;
      },
    });
  }

  imagenFallback(event: Event): void {
    (event.target as HTMLImageElement).src = 'assets/logos/logo-isc.png';
  }
}
