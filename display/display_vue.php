<?php
$poliParam = isset($_GET['poli']) ? $_GET['poli'] : '';
$interval = isset($_GET['interval']) ? (int)$_GET['interval'] : 5000;
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Display Antrian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Vuetify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@2.6.15/dist/vuetify.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">
</head>

<body>
    <div id="app">
        <v-app>
            <v-container>
                <v-row>
                    <v-col cols="12" class="text-center">
                        <h2>Display Antrian</h2>
                        <div>Poli: {{ poli.join(', ') }}</div>
                    </v-col>
                </v-row>

                <v-row v-for="(data, namaPoli) in poliData" :key="namaPoli">
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-title class="blue lighten-4">
                                <v-icon left>mdi-hospital-building</v-icon>
                                {{ namaPoli }}
                            </v-card-title>
                            <v-card-text>
                                <v-row>
                                    <v-col cols="4">
                                        <h4>Dipanggil</h4>
                                        <v-list dense>
                                            <v-list-item v-for="pasien in data.dipanggil" :key="pasien.no_antrian">
                                                <v-list-item-content>
                                                    <v-list-item-title>{{ pasien.no_antrian }} -
                                                        {{ pasien.nama_pasien }}</v-list-item-title>
                                                    <v-list-item-subtitle>RM: {{ pasien.no_rm }} |
                                                        {{ pasien.waktu_kunjungan }}</v-list-item-subtitle>
                                                </v-list-item-content>
                                            </v-list-item>
                                        </v-list>
                                    </v-col>

                                    <v-col cols="4">
                                        <h4>Menunggu</h4>
                                        <v-list dense>
                                            <v-list-item v-for="pasien in data.menunggu" :key="pasien.no_antrian">
                                                <v-list-item-content>
                                                    <v-list-item-title>{{ pasien.no_antrian }} -
                                                        {{ pasien.nama_pasien }}</v-list-item-title>
                                                    <v-list-item-subtitle>RM: {{ pasien.no_rm }} |
                                                        {{ pasien.waktu_kunjungan }}</v-list-item-subtitle>
                                                </v-list-item-content>
                                            </v-list-item>
                                        </v-list>
                                    </v-col>

                                    <v-col cols="4">
                                        <h4>Selesai</h4>
                                        <v-list dense>
                                            <v-list-item v-for="pasien in data.sudah" :key="pasien.no_antrian">
                                                <v-list-item-content>
                                                    <v-list-item-title>{{ pasien.no_antrian }} -
                                                        {{ pasien.nama_pasien }}</v-list-item-title>
                                                    <v-list-item-subtitle>RM: {{ pasien.no_rm }} |
                                                        {{ pasien.waktu_kunjungan }}</v-list-item-subtitle>
                                                </v-list-item-content>
                                            </v-list-item>
                                        </v-list>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </v-app>
    </div>

    <!-- Vue & Vuetify -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.6.15/dist/vuetify.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
    new Vue({
        el: '#app',
        vuetify: new Vuetify(),
        data: {
            poli: <?php echo json_encode(explode(',', $poliParam)); ?>,
            interval: <?php echo $interval; ?>,
            poliData: {}
        },
        mounted() {
            this.fetchData();
            setInterval(this.fetchData, this.interval);
        },
        methods: {
            fetchData() {
                axios.get('get_antrian_display.php', {
                        params: {
                            poli: this.poli.join(',')
                        }
                    })
                    .then(res => {
                        this.poliData = res.data;
                    })
                    .catch(err => {
                        console.error('Gagal ambil data:', err);
                    });
            }
        }
    });
    </script>
</body>

</html>