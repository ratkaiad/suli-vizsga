import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Lablec } from './lablec.component';

describe('Lablec', () => {
  let component: Lablec;
  let fixture: ComponentFixture<Lablec>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      declarations: [Lablec],
    }).compileComponents();

    fixture = TestBed.createComponent(Lablec);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
