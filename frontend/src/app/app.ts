import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';
import { Header } from './shared/header/header';
import { TitleBand } from './shared/title-band/title-band';
import { Footer } from './shared/footer/footer';

@Component({
  imports: [RouterOutlet, Header, TitleBand, Footer],
  selector: 'app-root',
  styleUrl: './app.scss',
  templateUrl: './app.html',
})
export class App {}
