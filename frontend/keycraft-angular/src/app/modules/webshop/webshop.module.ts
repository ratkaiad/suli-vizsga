import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule, Routes } from '@angular/router';

import { WebshopComponent } from './webshop.component';
import { FooldalComponent } from './pages';
import { TermekKartyaComponent } from '../../components';

@NgModule({
  declarations: [
    WebshopComponent,

    // saját oldalaink deklarációi
    FooldalComponent,

    // partialok, componentek és widgetek
    TermekKartyaComponent
  ],
  imports: [
    CommonModule,
    RouterModule.forChild([
      {
        path: '', 
        component: WebshopComponent,
        children: [
          {
            path: '',
            component: FooldalComponent
          }        
        ]
      }
    ])
  ],
})
export class WebshopModule {}
