import { TestBed } from '@angular/core/testing';

import { Uczniowie } from './uczniowie';

describe('Uczniowie', () => {
  let service: Uczniowie;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(Uczniowie);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
