<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("notification_templates")->insert([
            [
                "id" => 1,
                "act" => "Verify_Email_Notification_al",
                "name" => "Verify Email Notification",
                "subj" => "Verifiko dhe hyr ne llogari",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Verifiko dhe hyr ne llogari</h3>
                    </div>
                    <div class="content">
                        <p>Përshëndetje {{name}},</p>
                        <p>Verifikojeni veten më poshtë për tu identifikuar në llogarinë tuaj në BOB.com</p>
                        <p>Lidhja mund të përdoret vetëm një herë dhe skadon për 10 minuta nëse nuk e përdorni.</p>
                        <a href="{{token}}" class="btn">Verifiko llogarine</a>
                        <p>Nëse nuk e sheh butonin më sipër <a href="{{token}}" class="custom-link"><b>Verifiko llogarine
                            këtu</b></a>
                        </p>
                        <p>Nëse nuk keni kërkuar këtë verifikim llogarie, mund ta injoroni këtë email.</p>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],
            [
                "id" => 2,
                "act" => "New_Member_Notification_al",
                "name" => "New Member Notification",
                "subj" => "Mirë se vini në BOB",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Mirë se vini në BOB </h3>
                    </div>
                    <div class="content">
                        <p>Përshëndetje {{name}},</p>
                        <p>Faleminderit që verifikuat email-in tuaj! Tani, llogaria juaj është plotësisht aktive dhe mund të përfitoni nga të gjitha shërbimet tona.</p>
                        <p>Presim t ju shohim se shpejti,</p>
                        <a href="{{url}}" class="btn">Hyr ne llogari</a>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],
            [
                "id" => 3,
                "act" => "Reset_Password_Notification_al",
                "name" => "Reset Password Code Notification",
                "subj" => "Rivendosja e Fjalëkalimit tuaj",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Rivendosja e Fjalëkalimit tuaj </h3>
                    </div>
                    <div class="content">
                        <p>Përshëndetje {{name}},</p>
                        <p>Kemi marrë një kërkesë për të rivendosur fjalëkalimin tuaj. Përdorni kodin e mëposhtëm për të përfunduar procesin e rivendosjes:</p>
                        <p>Kodi juaj i verifikimit: <b>{{code}}</b></p>
                        <p>Ky kod është i vlefshëm për 30 minuta. Nëse nuk keni kërkuar rivendosjen e fjalëkalimit, ju lutemi injoroni këtë email.</p>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],

            [
                "id" => 4,
                "act" => "Password_Reset_Successfully_al",
                "name" => "Password Reset Successfully Notification",
                "subj" => "Fjalëkalimi juaj është rivendosur me sukses",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Fjalëkalimi juaj është rivendosur me sukses</h3>
                    </div>
                    <div class="content">
                        <p>Përshëndetje {{name}},</p>
                        <p>Fjalëkalimi juaj është rivendosur me sukses. Tani mund të hyni në llogarinë tuaj duke përdorur fjalëkalimin e ri.</p>
                        <p>Nëse nuk keni kërkuar këtë ndryshim ose keni ndonjë shqetësim për sigurinë e llogarisë suaj, ju rekomandojmë që të kontaktoni menjëherë ekipin tonë të mbështetjes.</p>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],

            [
                "id" => 5,
                "act" => "Create_User_Admin_al",
                "name" => "User Created By The Admin",
                "subj" => "Mirësevini në BOB.al – Veprim i Nevojshëm për Vendosjen e Fjalëkalimit të Përhershëm",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                  <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Mirësevini në BOB.al</h3>
                    </div>
                    <div class="content">
                        <p>I/E nderuar  {{name}},</p>
                        <p>Jemi të lumtur t ju mirëpresim në BOB.al! Llogaria juaj është krijuar me sukses nga ekipi ynë administrativ. <br>Këto janë të dhënat tuaja të përkohshme për hyrje:.</p>
                        <ul>
                            <li><strong>Përdoruesi:</strong> {{email}}</li>
                            <li><strong>Fjalëkalimi i Përkohshëm:</strong> {{temporaryPassword}}</li>
                        </ul>
                        <h3>Hapat e Tjerë:</h3>
                        <p>Për arsye sigurie, ju kërkohet të ndryshoni fjalëkalimin tuaj herën e parë që hyni. Ju lutemi ndiqni këto hapa:</p>
                        <ol>
                            <li>Shkoni te <a href="{{url}}" style="color: #13badf;">Linku për Hyrje</a>.</li>
                            <li>Hyni duke përdorur fjalëkalimin e përkohshëm të dhënë më sipër.</li>
                            <li>Do t ju kërkohet të vendosni një fjalëkalim të ri dhe të përhershëm.</li>
                        </ol>
                        <p>Nëse hasni ndonjë problem gjatë hyrjes ose keni nevojë për ndihmë, mos hezitoni të na kontaktoni në 
                            <a href="mailto:"{{companyEmail}}" style="color: #13badf;">{{companyEmail}}</a>.
                        </p>
                        <p>Me respekt,<br>
                            <strong>BOB.al</strong><br>
                        </p>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],

            [
                "id" => 6,
                "act" => "Accept_Bussiness_Aplication_al",
                "name" => "Accept Application Form",
                "subj" => "Mirësevini në BOB.al – Kërkesa juaj është pranuar ",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                  <body>
                    <div class="container">
                        <div class="header">
                            <h1>BOB</h1>
                            <h3>Mirësevini në BOB.al</h3>
                        </div>
                        <div class="content">
                            <p>I/E nderuar  {{name}},</p>
                            <p>Faleminderit që keni aplikuar për të regjistruar biznesin tuaj në BOB.al. Kërkesa juaj është pranuar dhe më poshtë do të gjeni detajet e biznesit tuaj.
                            </p>
                            <h4>Detajet e biznesit:</h4>
                            <ul>
                                <li><strong>Emri i biznesit: </strong> {{business_name}}</li>
                                <li><strong>Email i biznesit:</strong> {{business_email}}</li>
                            </ul>
                            <h4>Të dhënat e përdoruesit për hyrje:</h4>
                            <ul>
                                <li><strong>Email :</strong> {{email}}</li>
                                <li><strong>Fjalëkalimi i përkohshëm:</strong> {{temporaryPassword}}</li>
                            </ul>
                            <p>Për të menaxhuar biznesin tuaj, ju lutemi të hyni në platformën <a href="{{url}}" style="color: #13badf;">BOB.al</a> duke përdorur të dhënat e mësipërme.</p>
                            <p>Nëse hasni ndonjë vështirësi gjatë hyrjes ose keni nevojë për ndihmë, ju lutemi të na kontaktoni në 
                                <a href="mailto:"{{companyEmail}}" style="color: #13badf;">{{companyEmail}}</a>.
                            </p>
                            <p>Me respekt,<br>
                                <strong>BOB.al</strong><br>
                            </p>
                        </div>
                        <hr>
                        <div class="footer">
                            <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                        </div>
                    </div>

                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],
            [
                "id" => 7,
                "act" => "Create_Bussiness_Staff_al",
                "name" => "Accept Application Form",
                "subj" => "Mirësevini në BOB.al",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                 <body>
                <div class="container">
                    <div class="header">
                        <h1>BOB</h1>
                        <h3>Mirësevini në BOB.al</h3>
                    </div>
                    <div class="content">
                        <p>I/E nderuar {{name}},</p>
                        <p>Jemi të lumtur t ju informojmë që jeni regjistruar si <strong>{{role}}</strong> për menaxhimin e plazhit: <strong>{{beach}}</strong>.</p>
                        <h4>Detajet e Plazhit:</h4>
                        <ul>
                            <li><strong>Emri i Plazhit:</strong> {{beach}}</li>
                        </ul>
                        <h4>Të dhënat e hyrjes për përdoruesin:</h4>
                        <ul>
                            <li><strong>Email:</strong> {{email}}</li>
                            <li><strong>Fjalëkalimi i përkohshëm:</strong> {{temporaryPassword}}</li>
                        </ul>
                        <p>Për të menaxhuar plazhin tuaj, ju lutemi hyni në <a href="{{url}}" class="custom-link">platformën BOB.al</a> duke përdorur të dhënat e hyrjes të listuara më sipër.</p>
                        <p>Nëse hasni ndonjë problem gjatë hyrjes ose keni nevojë për ndihmë, ju lutemi na kontaktoni në 
                            <a href="mailto:{{companyEmail}}" class="custom-link">{{companyEmail}}</a>.
                        </p>
                        <p>Me respekt,<br>
                            <strong>Ekipi BOB.al</strong>
                        </p>
                    </div>
                    <hr>
                    <div class="footer">
                        <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                    </div>
                </div>
                </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],

            [
                "id" => 8,
                "act" => "Booking_Confirmation_al",
                "name" => "Confirm Booking",
                "subj" => "Konfirmimi i Rezervimit në BOB.al",
                "email_body" =>
                '<!DOCTYPE html>
                  <html>
                  <head>
                  <style>' . $this->getStyles() . '</style></head>
                 <body>
                <div class="container">
                        <div class="header">
                            <h1>BOB</h1>
                            <h3>Konfirmimi i Rezervimit në BOB.al</h3>
                        </div>
                        <div class="content">
                            <p>Përshëndetje {{name}},</p>
                            <p>Faleminderit që keni rezervuar një shazllon në plazhin tonë! Ne jemi të lumtur të konfirmojmë që rezervimi juaj është kryer me sukses.</p>
                            <h4>Detajet e Rezervimit Tënd:</h4>
                            <ul>
                                <li><strong>Emri i Përdoruesit:</strong> {{name}}</li>
                                <li><strong>Shazllon:</strong> {{umbrella}}</li>
                                <li><strong>Plazhi:</strong> {{beach}}</li>
                                <li><strong>Data e Rezervimit:</strong> {{date}}</li>
                                <li><strong>Koha e Arritjes:</strong> {{arrive_time}}</li>
                                <li><strong>Nga:</strong> {{from}} <strong>deri me</strong> {{to}}</li>
                            </ul>
                        <p><strong>Instruksione për Arritjen:</strong> Për të arritur në plazh, ju lutem sigurohuni që të arrini deri në {{arrive_time}} për të shfrytëzuar shazllonin tuaj. Ne rekomandojmë që të vini pak më herët për të shmangur ndonjë vonesë dhe për të siguruar vendin tuaj të rezervuar.</p>    
                            <p>Ne mezi presim t ju mirëpresim në plazhin tonë dhe shpresojmë që do të kaloni një ditë të mrekullueshme!</p>
                            <p>Me respekt,<br>
                                <strong>Ekipi BOB.al</strong>
                            </p>
                        </div>
                        <hr>
                        <div class="footer">
                            <p><b>&copy;2024 BOB. Te gjitha te drejtat te rezervuara</b></p>
                        </div>
                    </div>
                    </div>
                </body>
                </html>',
                "shortcodes" => '',
                "email_status" => 1,
                "sms_status" => 0,
                "created_at" => "2024-11-03 12:00:00",
                "updated_at" => "2024-11-03 13:04:13",
            ],
        ]);
    }

    private function getStyles(): string
    {
        return '
            body {
                margin: 0;
                padding: 0;
                background-color: #f7f7f7;
                font-family: Helvetica, Arial, sans-serif;
            }
            .container {
                margin: 0 auto;
                max-width: 600px;
                padding: 20px;
                background-color: #fff;
                border: 1px solid #dedede;
                box-shadow: 0 1px 4px rgba(0, 0, 0, .1);
                border-radius: 3px;
            }
            .header {
                background-color: #000;
                color: #fff;
                padding: 20px;
                border-radius: 8px;
                text-align: left;
            }
            .header h1 {
                color: #13badf;
                margin: 0;
                font-size: 30px;
            }
            .header h3 {
                color: #ffffff;
                margin: 0;
                font-size: 20px;
                padding-top: 5px;
                font-weight: normal;
            }
            .content {
                padding: 20px;
                font-size: 14px;
                line-height: 1.5;
                color: #333;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                margin-top: 20px;
                background-color: #13badf;
                color: #fff;
                text-decoration: none;
                border-radius: 5px;
                font-weight: bold;
            }
            .footer {
                padding: 20px;
                text-align: center;
                font-size: 12px;
                color: #777;
            }
        ';
    }
}
