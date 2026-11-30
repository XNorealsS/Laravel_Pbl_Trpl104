"""
Uji Verifikasi Aljabar Boolean - Proyek P1 (PBL-TRPL104: JajanRia)
Aturan Keputusan: Kelayakan Eksekusi Verifikasi Pembayaran Pesanan F(A, B, C, D)

Variabel masukan:
  A = 1 jika aktor adalah Admin aktif
  B = 1 jika aktor adalah Seller aktif pemilik lapak pesanan
  C = 1 jika bukti pembayaran sudah diunggah pembeli
  D = 1 jika status pembayaran sudah Lunas
"""

from itertools import product


def aturan_bisnis(a: int, b: int, c: int, d: int) -> int:
    """Representasi langsung 3 skenario kebijakan verifikasi JajanRia."""
    skenario_seller = b and c and (not d)
    skenario_admin_normal = a and c and (not d)
    skenario_admin_override = a and (not c) and (not d)
    return int(bool(skenario_seller or skenario_admin_normal or skenario_admin_override))


def sop_kanonik(a: int, b: int, c: int, d: int) -> int:
    """Bentuk kanonik SOP: m6 + m8 + m10 + m12 + m14."""
    return int(
        (not a and b and c and not d)
        or (a and not b and not c and not d)
        or (a and not b and c and not d)
        or (a and b and not c and not d)
        or (a and b and c and not d)
    )


def sop_minimal(a: int, b: int, c: int, d: int) -> int:
    """Hasil penyederhanaan SOP minimal: F = A*D' + B*C*D'."""
    return int((a and not d) or (b and c and not d))


def pos_minimal(a: int, b: int, c: int, d: int) -> int:
    """Hasil penyederhanaan POS minimal: F = D' * (A + B) * (A + C)."""
    return int((not d) and (a or b) and (a or c))


def bentuk_terfaktor(a: int, b: int, c: int, d: int) -> int:
    """Bentuk terfaktor paling efisien (4 gerbang): F = D' * (A + B*C)."""
    return int((not d) and (a or (b and c)))


def main() -> None:
    print("No | A B C D | Aturan | SOP-K | SOP-M | POS-M | Faktor | Status")
    print("-" * 64)

    minterms = []
    for idx, (a, b, c, d) in enumerate(product([0, 1], repeat=4)):
        r_bisnis = aturan_bisnis(a, b, c, d)
        r_sop_k = sop_kanonik(a, b, c, d)
        r_sop_m = sop_minimal(a, b, c, d)
        r_pos_m = pos_minimal(a, b, c, d)
        r_faktor = bentuk_terfaktor(a, b, c, d)

        assert r_bisnis == r_sop_k == r_sop_m == r_pos_m == r_faktor, (
            f"Mismatch pada m{idx} ({a}{b}{c}{d})"
        )
        if r_faktor == 1:
            minterms.append(idx)

        print(
            f"{idx:2d} | {a} {b} {c} {d} |   {r_bisnis}    |   {r_sop_k}   |   {r_sop_m}   |"
            f"   {r_pos_m}   |   {r_faktor}    | PASS"
        )

    print("-" * 64)
    print(f"Total kombinasi diuji : 16/16 PASS (100% ekuivalen)")
    print(f"Daftar minterm (F=1)  : Sigma m({', '.join(map(str, minterms))})")


if __name__ == "__main__":
    main()
