import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';

/**
 * Megosztott modul, amit minden feature modulba (webshop, admin) be tudunk linkelni. 
 * Mindent amit ebben a modulban deklarálunk, azt az exports-ok között exportálnunk is kell, 
 * hogy a többi modul lássa.
 */
@NgModule({
  declarations: [

  ],
  imports: [
    CommonModule
  ],
  exports: [

  ]
})
export class CoreModule {



}
