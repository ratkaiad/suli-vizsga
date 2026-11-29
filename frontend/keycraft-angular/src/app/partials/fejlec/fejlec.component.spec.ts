import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Fejlec } from './fejlec.component';

describe('Fejlec', () => {
  let component: Fejlec;
  let fixture: ComponentFixture<Fejlec>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      declarations: [Fejlec],
    }).compileComponents();

    fixture = TestBed.createComponent(Fejlec);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
