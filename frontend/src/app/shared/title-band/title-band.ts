import { Component, Input } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  imports: [CommonModule],
  selector: 'app-title-band',
  styleUrl: './title-band.scss',
  templateUrl: './title-band.html',
})
export class TitleBand {
  @Input() title = 'Sistema de Gestión ISC';
  @Input() subtitle = '';
}
