<?php

namespace app\controllers;

use app\models\Paket;
use app\models\PaketSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PaketController implements the CRUD actions for Paket model.
 */
class PaketController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Paket models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PaketSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $isAdmin = !\Yii::$app->user->isGuest && \Yii::$app->user->identity->isAdmin();
        if (!$isAdmin) {
            $dataProvider->query->andWhere(['is_active' => true]);
        }
        $dataProvider->query->orderBy(['is_active' => SORT_DESC, 'id_paket' => SORT_ASC]);

        $ratingsRaw = \app\models\Pemesanan::find()
            ->select(['id_paket', 'avg_rating' => 'AVG(rating)', 'total_reviews' => 'COUNT(*)'])
            ->where(['status_pemesanan' => \app\models\Pemesanan::STATUS_PEMESANAN_SELESAI])
            ->andWhere(['not', ['rating' => null]])
            ->groupBy(['id_paket'])
            ->asArray()
            ->all();
        $packageRatings = [];
        foreach ($ratingsRaw as $row) {
            $packageRatings[(int)$row['id_paket']] = [
                'avg' => round((float)$row['avg_rating'], 1),
                'count' => (int)$row['total_reviews'],
            ];
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'packageRatings' => $packageRatings,
        ]);
    }

    /**
     * Displays a single Paket model.
     * @param int $id_paket Id Paket
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_paket)
    {
        $model = $this->findModel($id_paket);
        $reviews = \app\models\Pemesanan::find()
            ->with(['user'])
            ->where([
                'id_paket' => $model->id_paket,
                'status_pemesanan' => \app\models\Pemesanan::STATUS_PEMESANAN_SELESAI,
            ])
            ->andWhere(['not', ['rating' => null]])
            ->orderBy(['updated_at' => SORT_DESC, 'id_pemesanan' => SORT_DESC])
            ->all();
        $totalReviews = count($reviews);
        $avgRating = $totalReviews > 0
            ? round(array_sum(array_map(static fn($r) => (int)$r->rating, $reviews)) / $totalReviews, 1)
            : 0.0;

        return $this->render('view', [
            'model' => $model,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'totalReviews' => $totalReviews,
        ]);
    }

    /**
     * Creates a new Paket model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Paket();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $this->handleImageUpload($model) && $model->save()) {
                return $this->redirect(['view', 'id_paket' => $model->id_paket]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Paket model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_paket Id Paket
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_paket)
    {
        $model = $this->findModel($id_paket);
        $previousImage = $model->gambar;

        if ($this->request->isPost && $model->load($this->request->post()) && $this->handleImageUpload($model, $previousImage) && $model->save()) {
            return $this->redirect(['view', 'id_paket' => $model->id_paket]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Paket model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_paket Id Paket
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_paket)
    {
        $this->findModel($id_paket)->delete();

        return $this->redirect(['index']);
    }

    public function actionCalendarAvailability(?int $year = null, ?int $month = null): \stdClass
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $year = $year ?? (int)date('Y');
        $month = $month ?? (int)date('n');
        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            throw new \yii\web\BadRequestHttpException('Bulan kalender tidak valid.');
        }

        \app\models\Pemesanan::cancelExpiredPaymentOrders();
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));
        $counts = \app\models\Pemesanan::find()
            ->select([
                'tanggal_acara',
                'booking_count' => new \yii\db\Expression('COUNT(*)'),
            ])
            ->where(['between', 'tanggal_acara', $startDate, $endDate])
            ->andWhere(['<>', 'status_pemesanan', \app\models\Pemesanan::STATUS_PEMESANAN_DIBATALKAN])
            ->groupBy(['tanggal_acara'])
            ->asArray()
            ->all();

        $bookingsByDate = [];
        foreach ($counts as $count) {
            $bookingsByDate[$count['tanggal_acara']] = (int)$count['booking_count'];
        }
        $closedDates = \app\models\TanggalNonaktif::find()
            ->select('tanggal')
            ->where(['between', 'tanggal', $startDate, $endDate])
            ->column();
        foreach ($closedDates as $closedDate) {
            $bookingsByDate[$closedDate] = 2;
        }

        return (object)$bookingsByDate;
    }

    protected function handleImageUpload(Paket $model, ?string $previousImage = null): bool
    {
        $model->imageFile = \yii\web\UploadedFile::getInstance($model, 'imageFile');
        if ($model->imageFile === null) {
            if ($previousImage !== null && trim((string)$model->gambar) === '') {
                $model->gambar = $previousImage;
            }
            return true;
        }

        if (!$model->validate(['imageFile'])) {
            return false;
        }

        $uploadDir = \Yii::getAlias('@webroot/uploads');
        \yii\helpers\FileHelper::createDirectory($uploadDir);
        $ext = strtolower((string)$model->imageFile->extension);
        $fileName = 'paket-' . date('YmdHis') . '-' . substr(md5($model->imageFile->baseName . microtime()), 0, 6) . '.' . $ext;
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

        if (!$model->imageFile->saveAs($targetPath)) {
            $model->addError('imageFile', 'Gagal menyimpan foto paket ke server.');
            return false;
        }

        $model->gambar = $fileName;
        $model->imageFile = null;
        return true;
    }

    /**
     * Finds the Paket model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_paket Id Paket
     * @return Paket the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_paket)
    {
        if (($model = Paket::findOne(['id_paket' => $id_paket])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
