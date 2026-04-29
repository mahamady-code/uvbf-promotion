<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Téléchargement PDF</title>
    <!-- Script pour générer un vrai fichier PDF côté client -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap');

        body { font-family: 'Outfit', sans-serif; color: #1e293b; margin: 0; background: #f8fafc;}
        
        #loader { text-align: center; margin-top: 30vh; }
        .spinner { width: 50px; height: 50px; border: 5px solid #e2e8f0; border-top-color: #006837; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px; }
        @keyframes spin { to { transform: rotate(360deg); } }

        #pdf-content { 
            padding: 50px; 
            background: white; 
            width: 800px; 
            margin: 0 auto; 
            position: relative;
            border: 20px solid #f1f5f9;
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(0, 104, 55, 0.03);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }

        .header { 
            text-align: center; 
            border-bottom: 4px double #006837; 
            padding-bottom: 30px; 
            margin-bottom: 40px;
            position: relative;
            z-index: 10;
        }
        .header h1 { margin: 0; font-size: 28px; font-weight: 900; text-transform: uppercase; color: #006837; letter-spacing: -1px; }
        .header p { margin: 10px 0 0; font-weight: 700; color: #64748b; font-size: 14px; text-transform: uppercase; }
        
        .section { margin-bottom: 35px; position: relative; z-index: 10; }
        .section h2 { 
            font-size: 12px; 
            font-weight: 900; 
            color: #006837; 
            border-left: 4px solid #006837; 
            padding-left: 15px; 
            margin-bottom: 20px; 
            text-transform: uppercase; 
            letter-spacing: 2px;
        }
        
        .row { margin-bottom: 12px; line-height: 1.6; font-size: 15px; display: flex; align-items: baseline; }
        .label { font-weight: 700; width: 220px; color: #64748b; font-size: 13px; text-transform: uppercase; }
        .value { flex: 1; color: #1e293b; font-weight: 500; }
        
        .message-box { 
            border: 2px solid #f1f5f9; 
            padding: 25px; 
            background: #f8fafc; 
            border-radius: 20px;
            font-style: italic; 
            color: #475569;
            font-size: 14px;
        }
        
        .footer { margin-top: 80px; display: flex; justify-content: space-between; position: relative; z-index: 10; }
        .signature-box { 
            border: 2px dashed #e2e8f0; 
            padding: 30px; 
            border-radius: 25px;
            width: 300px; 
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <!-- Message de patience -->
    <div id="loader">
        <div class="spinner"></div>
        <h2 style="font-weight: 900; color: #1e293b; text-transform: uppercase; letter-spacing: -1px;">Génération du Dossier Officiel...</h2>
        <p style="color: #64748b; font-weight: 500;">Prêt pour impression haute qualité.</p>
    </div>

    <!-- C'est ce bloc invisible qui est photographié et transformé en VRAI PDF -->
    <div style="position: absolute; left: -9999px;">
        <div id="pdf-content">
            <div class="watermark">UVBF ADMISSION</div>
            
            <div class="header">
                <h1>Université Virtuelle du Burkina Faso</h1>
                <p>Pôle Sciences Informatiques & Applications</p>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px;">
                <div style="font-size: 24px; font-weight: 900; color: #1e293b; letter-spacing: -1px;">
                    FICHE DE CANDIDATURE
                </div>
                <div style="text-align: right; font-size: 11px; font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">
                    Réf. #{{ str_pad($preinscription->id, 6, '0', STR_PAD_LEFT) }}<br>
                    Émis le {{ $preinscription->created_at->format('d/m/Y') }}
                </div>
            </div>

            <div class="section">
                <h2>1. État Civil du Candidat</h2>
                <div class="row"><span class="label">Nom :</span> <span class="value" style="font-size: 20px; font-weight: 900; color: #006837;">{{ $preinscription->nom }}</span></div>
                <div class="row"><span class="label">Prénom(s) :</span> <span class="value" style="font-size: 18px; font-weight: 700;">{{ $preinscription->prenom }}</span></div>
                <div class="row"><span class="label">Contact Email :</span> <span class="value">{{ $preinscription->email }}</span></div>
                <div class="row"><span class="label">Téléphone :</span> <span class="value">{{ $preinscription->telephone }}</span></div>
            </div>

            <div class="section">
                <h2>2. Informations Académiques</h2>
                <div class="row"><span class="label">Diplôme Source :</span> <span class="value">{{ $preinscription->diplome }}</span></div>
                <div class="row"><span class="label">Vœu de Formation :</span> <span class="value" style="font-weight: 900; color: #006837;">{{ $preinscription->formation->titre ?? 'Non spécifiée' }}</span></div>
            </div>

            @if($preinscription->message)
            <div class="section">
                <h2>3. Note d'Intention</h2>
                <div class="message-box">" {{ $preinscription->message }} "</div>
            </div>
            @endif

            <div class="footer">
                <div style="font-size: 10px; color: #94a3b8; font-weight: 700; text-transform: uppercase;">
                    Document généré numériquement par le portail de préinscription de l'UVBF.<br>
                    Validité soumise à vérification des pièces originales.
                </div>
                <div class="signature-box">
                    <span style="font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Validation Administrative</span><br><br><br><br>
                    <div style="border-top: 1px solid #e2e8f0; padding-top: 5px;">Sceau & Signature</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dès que la page s'ouvre, on fabrique le PDF et on le télécharge
        document.addEventListener("DOMContentLoaded", function() {
            var element = document.getElementById('pdf-content');
            
            var opt = {
                margin:       [10, 10, 10, 10], // Marges [top, left, bottom, right]
                filename:     'Fiche_Etudiant_{{ str_replace(' ', '_', $preinscription->nom) }}.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Commandes de génération avec html2pdf.js
            html2pdf().set(opt).from(element).save().then(function() {
                document.getElementById('loader').innerHTML = '<h2 style="color:green;">✅ Vrai Fichier PDF généré et téléchargé !</h2><p>Vous pouvez fermer cette fenêtre.</p>';
            });
        });
    </script>
</body>
</html>
