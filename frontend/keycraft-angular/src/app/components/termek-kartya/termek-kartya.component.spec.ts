import { ComponentFixture, TestBed } from '@angular/core/testing';
import { TermekKartya } from './termek-kartya.component';

describe('TermekKartya', () => {
  let component: TermekKartya;
  let fixture: ComponentFixture<TermekKartya>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      declarations: [TermekKartya],
    }).compileComponents();

    fixture = TestBed.createComponent(TermekKartya);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
