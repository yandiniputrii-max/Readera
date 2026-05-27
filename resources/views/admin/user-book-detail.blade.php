<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $book->title }} - Readera</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        :root{
            --primary:#8b5cf6;
            --secondary:#ec4899;
            --dark:#0f172a;
            --card:#1e293b;
            --muted:#94a3b8;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;

            background:
            radial-gradient(circle at top left,rgba(139,92,246,.25),transparent 30%),
            radial-gradient(circle at bottom right,rgba(236,72,153,.18),transparent 30%),
            linear-gradient(135deg,#090516,#140a28,#090516);

            color:white;
            min-height:100vh;
            padding:40px;
        }

        .container{
            max-width:1250px;
            margin:auto;
        }

        .detail-wrapper{
            display:grid;
            grid-template-columns:340px 1fr;
            gap:34px;
            align-items:start;
        }

      .book-cover{
    width:100%;
    min-height:520px;
    border-radius:34px;
    overflow:hidden;
    background:#211537;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:22px;
}

.book-cover img{
    width:100%;
    height:100%;
    max-height:620px;
    object-fit:contain;
    display:block;
}

.cover-empty{
    font-size:80px;
}

        .detail-card{
            background:rgba(255,255,255,.07);
            border:1px solid rgba(255,255,255,.08);
            backdrop-filter:blur(20px);

            border-radius:34px;
            padding:42px;

            box-shadow:0 25px 60px rgba(0,0,0,.35);
        }

        .badge{
            display:inline-flex;
            align-items:center;
            gap:8px;

            padding:10px 18px;
            border-radius:999px;

            background:#22c55e22;
            color:#bbf7d0;

            font-weight:800;
            font-size:14px;

            margin-bottom:24px;
        }

        .title{
            font-size:58px;
            font-weight:900;
            line-height:1.05;
            margin-bottom:10px;
        }

        .author{
            font-size:24px;
            color:#d8b4fe;
            margin-bottom:30px;
            font-weight:600;
        }

        .book-meta-modern{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:16px;
            margin-bottom:30px;
        }

        .meta-modern-card{
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.06);

            border-radius:22px;
            padding:20px;
        }

        .meta-modern-card span{
            display:block;
            font-size:13px;
            color:#94a3b8;
            margin-bottom:8px;
        }

        .meta-modern-card strong{
            font-size:18px;
            font-weight:800;
        }

        .description{
            line-height:1.9;
            color:#e2e8f0;
            margin-bottom:34px;
        }

        .actions{
            display:flex;
            gap:18px;
            flex-wrap:wrap;
            margin-bottom:40px;
        }

        .btn{
            border:none;
            text-decoration:none;
            cursor:pointer;

            padding:16px 28px;
            border-radius:18px;

            font-weight:800;
            font-size:15px;

            transition:.25s;

            display:inline-flex;
            align-items:center;
            justify-content:center;
        }

        .btn:hover{
            transform:translateY(-4px);
        }

        .btn-primary{
            background:linear-gradient(135deg,#8b5cf6,#ec4899);
            color:white;
            box-shadow:0 15px 40px rgba(168,85,247,.35);
        }

        .btn-secondary{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.08);
            color:white;
        }

        /* REVIEW */

        .review-section{
            margin-top:12px;

            background:rgba(255,255,255,.96);
            border-radius:32px;

            padding:34px;
        }

        .review-title{
            color:#111827;
            font-size:34px;
            font-weight:900;
            margin-bottom:28px;
        }

        .review-form{
            display:flex;
            flex-direction:column;
            gap:16px;
            margin-bottom:34px;
        }

        .review-input,
        .review-textarea{
            width:100%;
            border:none;
            outline:none;

            background:#f8fafc;

            border-radius:18px;
            padding:18px;

            font-size:15px;
            font-family:inherit;
        }

        .review-textarea{
            min-height:120px;
            resize:none;
        }

        .review-btn{
            width:max-content;

            border:none;
            cursor:pointer;

            padding:15px 24px;
            border-radius:18px;

            background:linear-gradient(135deg,#8b5cf6,#ec4899);

            color:white;
            font-weight:800;
        }

        .review-list{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .review-modern-card{
            background:#f8fafc;
            border-radius:24px;
            padding:24px;
        }

        .review-top{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:16px;

            margin-bottom:14px;
        }

        .review-name{
            font-size:18px;
            font-weight:800;
            color:#111827;
        }

        .review-date{
            color:#6b7280;
            font-size:13px;
            margin-top:4px;
            font-weight:600;
        }

        .review-stars{
            font-size:18px;
        }

        .review-text{
            color:#4b5563;
            line-height:1.8;
            font-size:15px;
        }

        .no-review{
            color:#6b7280;
            font-weight:700;
        }

        @media(max-width:1000px){

            body{
                padding:22px;
            }

            .detail-wrapper{
                grid-template-columns:1fr;
            }

            .title{
                font-size:42px;
            }

            .book-meta-modern{
                grid-template-columns:1fr;
            }

            .cover{
                height:420px;
            }
        }

.related-books h2{
    color:#111827;
}

.related-books h2{
    font-size:40px;
    font-weight:800;
    margin-bottom:28px;
    color:#111827 !important;
}

.related-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
}

.related-card{
    text-decoration:none;
    color:#111827;
}

.related-card:hover{
    transform:translateY(-5px);
}

.related-card img{
    width:100%;
    height:260px;
    object-fit:cover;
    border-radius:22px;
}

.related-title{
    margin-top:12px;
    font-size:17px;
    font-weight:700;
    color:#111827;
    line-height:1.4;
}

.related-title:hover{
    color:#7c3aed;
}

.related-card *{
    color:#111827 !important;
}

@media(max-width:900px){

    .related-grid{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:600px){

    .related-grid{
        grid-template-columns:1fr;
    }

}

.related-placeholder{
    width:100%;
    height:260px;
    border-radius:22px;
    display:grid;
    place-items:center;
    background:linear-gradient(135deg,#8b5cf6,#ec4899);
    font-size:54px;
}
.borrow-btn,
.submit-borrow{
    width:100%;
    border:0;
    border-radius:18px;
    padding:16px;
    background:linear-gradient(135deg,#7c3aed,#ec4899);
    color:white;
    font-weight:900;
    cursor:pointer;
}

.modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(9,5,24,.72);
    backdrop-filter:blur(10px);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
    padding:24px;
}

.modal-overlay.active{
    display:flex;
}

.borrow-modal{
    width:min(680px,100%);
    max-height:90vh;
    overflow-y:auto;
    background:#ffffff;
    color:#171827;
    border-radius:34px;
    padding:34px;
    box-shadow:0 30px 90px rgba(0,0,0,.35);
    position:relative;
}

.borrow-modal h2{
    font-size:36px;
    color:#4c1d95;
    margin-bottom:10px;
}

.borrow-modal p{
    color:#64748b;
    margin-bottom:22px;
}

.close-modal{
    position:absolute;
    top:18px;
    right:20px;
    border:0;
    background:#f1f5f9;
    width:42px;
    height:42px;
    border-radius:50%;
    font-size:24px;
    cursor:pointer;
}

.book-info{
    background:#f4f1ff;
    border-radius:22px;
    padding:18px;
    margin-bottom:22px;
    line-height:1.7;
}

.borrow-modal label{
    display:block;
    margin:14px 0 8px;
    font-weight:900;
    color:#4c1d95;
}

.borrow-modal input,
.borrow-modal textarea{
    width:100%;
    border:1px solid #ddd6fe;
    border-radius:18px;
    padding:14px 18px;
    font-family:inherit;
    font-size:15px;
    outline:none;
}
    </style>

</head>

<body>

@php
    $avgRating = $book->reviews->avg('rating');
    $reviewCount = $book->reviews->count();
@endphp

<div class="container">

    <div class="detail-wrapper">

        <!-- COVER -->

        <div class="book-cover">
    @if(!empty($book->cover))
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
    @else
        <div class="cover-empty">📚</div>
    @endif
</div>
        <!-- DETAIL -->

        <div class="detail-card">

            <div class="badge">
                ● {{ $book->status ?? 'Tersedia' }}
            </div>

            <div class="title">
                {{ $book->title }}
            </div>

            <div class="author">
                {{ $book->author }}
            </div>

            <!-- META -->

            <div class="book-meta-modern">

                <div class="meta-modern-card">
                    <span>Penerbit</span>
                    <strong>{{ $book->publisher }}</strong>
                </div>

                <div class="meta-modern-card">
                    <span>Stok Buku</span>
                    <strong>{{ $book->stock }}</strong>
                </div>

                <div class="meta-modern-card">
                    <span>Rating</span>
                    <strong>
                        ⭐ {{ $reviewCount > 0 ? number_format($avgRating,1) : '0.0' }}
                    </strong>
                </div>

                <div class="meta-modern-card">
                    <span>Total Ulasan</span>
                    <strong>{{ $reviewCount }} Review</strong>
                </div>

            </div>

            <!-- DESC -->

            <div class="description">
                {{ $book->description ?? 'Belum ada deskripsi buku.' }}
            </div>

            <!-- BUTTON -->

            <div class="actions">

               <button type="button" class="borrow-btn" onclick="openBorrowModal()">
    Ajukan Peminjaman
</button>

                <a href="/user/catalog"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

            <!-- REVIEW -->

            <div class="review-section">

                <div class="review-title">
                    Ulasan Pembaca
                </div>

                <form
                    action="{{ route('user.review.store', $book->id) }}"
                    method="POST"
                    class="review-form"
                >

                    @csrf

                    <select name="rating" class="review-input">

                        <option value="5">⭐⭐⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="1">⭐</option>

                    </select>

                    <textarea
                        name="comment"
                        class="review-textarea"
                        placeholder="Tulis ulasan buku..."
                        required
                    ></textarea>

                    <button type="submit" class="review-btn">
                        Kirim Ulasan
                    </button>

                </form>

                <div class="review-list">

                    @forelse($book->reviews as $review)

                        <div class="review-modern-card">

                            <div class="review-top">

                                <div>

                                    <div class="review-name">
                                        {{ $review->user->name ?? 'Pengguna Readera' }}
                                    </div>

                                    <div class="review-date">
                                        {{ $review->created_at->translatedFormat('d F Y') }}
                                    </div>

                                </div>

                                <div class="review-stars">

                                    @for($i=1;$i<=5;$i++)
                                        {{ $i <= $review->rating ? '⭐' : '☆' }}
                                    @endfor

                                </div>

                            </div>

                            <div class="review-text">
                                {{ $review->comment }}
                            </div>

                        </div>

                    @empty

                        <div class="no-review">
                            Belum ada ulasan untuk buku ini.
                        </div>

                    @endforelse

<!-- RELATED BOOKS -->

<section class="related-books">

    <h2>Buku Serupa</h2>

    <div class="related-grid">

        @foreach($relatedBooks as $item)

            <a
                href="{{ route('user.book.detail', $item->id) }}"
                class="related-card"
            >

                @if($item->cover)
    <img src="{{ asset('storage/' . $item->cover) }}" alt="{{ $item->title }}">

               @else
    <div class="related-placeholder">📚</div>
@endif

               <div class="related-title">
    {{ $item->title }}
</div>

            </a>

        @endforeach

    </div>

</section>

                </div>

            </div>

        </div>

    </div>

</div>

<div id="borrowModal" class="modal-overlay">
    <div class="borrow-modal">
        <button class="close-modal" onclick="closeBorrowModal()">×</button>

        <h2>Ajukan Peminjaman</h2>
        <p>Lengkapi data peminjaman sebelum dikonfirmasi oleh petugas.</p>

        <div class="book-info">
            <strong>Buku:</strong> {{ $book->title }} <br>
            <strong>Penulis:</strong> {{ $book->author }} <br>
            <strong>Stok:</strong> {{ $book->stock }}
        </div>

        <form action="{{ route('user.borrow.submit', $book->id) }}" method="POST">
            @csrf

            <label>Nama Peminjam</label>
            <input type="text" value="{{ auth()->user()->name }}" readonly>

            <label>Tanggal Pinjam</label>
            <input type="date" name="borrow_date" required>

            <label>Tanggal Pengembalian / Jatuh Tempo</label>
            <input type="date" name="due_date" required>

            <label>Catatan</label>
            <textarea name="notes" rows="4" placeholder="Opsional..."></textarea>

            <button type="submit" class="submit-borrow">
                Kirim Pengajuan
            </button>
        </form>
    </div>
</div>

<script>
    function openBorrowModal(){
        document.getElementById('borrowModal').classList.add('active');
    }

    function closeBorrowModal(){
        document.getElementById('borrowModal').classList.remove('active');
    }
</script>


</body>
</html>