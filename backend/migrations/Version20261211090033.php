<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211090033 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE abteilung (abteilung_id SERIAL NOT NULL, name VARCHAR(100) NOT NULL, PRIMARY KEY(abteilung_id))');
        $this->addSql('CREATE TABLE fach (fach_id SERIAL NOT NULL, name VARCHAR(100) NOT NULL, art VARCHAR(20) NOT NULL, wochenstunden SMALLINT NOT NULL, gruppenteiler SMALLINT DEFAULT NULL, PRIMARY KEY(fach_id))');
        $this->addSql('CREATE TABLE fach_verantwortlicher (fach_id INT NOT NULL, lehrer_id INT NOT NULL, PRIMARY KEY(fach_id, lehrer_id))');
        $this->addSql('CREATE INDEX IDX_C3CB38B0FA2B40D ON fach_verantwortlicher (fach_id)');
        $this->addSql('CREATE INDEX IDX_C3CB38B03302EA81 ON fach_verantwortlicher (lehrer_id)');
        $this->addSql('CREATE TABLE fach_abteilung (fach_id INT NOT NULL, abteilung_id INT NOT NULL, PRIMARY KEY(fach_id, abteilung_id))');
        $this->addSql('CREATE INDEX IDX_8D8DB7DDFA2B40D ON fach_abteilung (fach_id)');
        $this->addSql('CREATE INDEX IDX_8D8DB7DDE862333F ON fach_abteilung (abteilung_id)');
        $this->addSql('CREATE TABLE fach_schulstufe (schulstufe SMALLINT NOT NULL, fach_id INT NOT NULL, PRIMARY KEY(fach_id, schulstufe))');
        $this->addSql('CREATE INDEX IDX_6C762FEDFA2B40D ON fach_schulstufe (fach_id)');
        $this->addSql('CREATE TABLE frist (frist_id SERIAL NOT NULL, schuljahr_id INT NOT NULL, typ VARCHAR(50) NOT NULL, datum DATE NOT NULL, PRIMARY KEY(frist_id))');
        $this->addSql('CREATE INDEX IDX_51A725836D9555 ON frist (schuljahr_id)');
        $this->addSql('COMMENT ON COLUMN frist.datum IS \'(DC2Type:date_immutable)\'');
        $this->addSql('CREATE TABLE klasse (klasse_id SERIAL NOT NULL, abteilung_id INT NOT NULL, bezeichnung VARCHAR(20) NOT NULL, schulstufe SMALLINT NOT NULL, schueler_anzahl SMALLINT NOT NULL, PRIMARY KEY(klasse_id))');
        $this->addSql('CREATE INDEX IDX_63D43DFBE862333F ON klasse (abteilung_id)');
        $this->addSql('CREATE TABLE kompetenz (kompetenz_id SERIAL NOT NULL, bezeichnung VARCHAR(100) NOT NULL, PRIMARY KEY(kompetenz_id))');
        $this->addSql('CREATE TABLE lehrer (lehrer_id SERIAL NOT NULL, user_id INT NOT NULL, kuerzel VARCHAR(10) NOT NULL, name VARCHAR(255) NOT NULL, wochenstunden SMALLINT NOT NULL, karenz_von DATE DEFAULT NULL, karenz_bis DATE DEFAULT NULL, teilzeit_hinweis VARCHAR(255) DEFAULT NULL, PRIMARY KEY(lehrer_id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_90407A9FDA3E942E ON lehrer (kuerzel)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_90407A9FA76ED395 ON lehrer (user_id)');
        $this->addSql('COMMENT ON COLUMN lehrer.karenz_von IS \'(DC2Type:date_immutable)\'');
        $this->addSql('COMMENT ON COLUMN lehrer.karenz_bis IS \'(DC2Type:date_immutable)\'');
        $this->addSql('CREATE TABLE lehrer_kompetenz (lehrer_id INT NOT NULL, kompetenz_id INT NOT NULL, PRIMARY KEY(lehrer_id, kompetenz_id))');
        $this->addSql('CREATE INDEX IDX_BE6E0EF13302EA81 ON lehrer_kompetenz (lehrer_id)');
        $this->addSql('CREATE INDEX IDX_BE6E0EF15616717A ON lehrer_kompetenz (kompetenz_id)');
        $this->addSql('CREATE TABLE otp_token (otp_id SERIAL NOT NULL, user_id INT NOT NULL, code_hash VARCHAR(255) NOT NULL, gueltig_bis TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, verwendet BOOLEAN NOT NULL, PRIMARY KEY(otp_id))');
        $this->addSql('CREATE INDEX IDX_C56CF99EA76ED395 ON otp_token (user_id)');
        $this->addSql('COMMENT ON COLUMN otp_token.gueltig_bis IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE role (role_id SERIAL NOT NULL, bezeichnung VARCHAR(50) NOT NULL, PRIMARY KEY(role_id))');
        $this->addSql('CREATE TABLE schuljahr (schuljahr_id SERIAL NOT NULL, bezeichnung VARCHAR(20) NOT NULL, ist_aktiv BOOLEAN NOT NULL, PRIMARY KEY(schuljahr_id))');
        $this->addSql('CREATE TABLE "user" (user_id SERIAL NOT NULL, role_id INT NOT NULL, email VARCHAR(180) NOT NULL, passwort_hash VARCHAR(255) DEFAULT NULL, ms_oid VARCHAR(36) DEFAULT NULL, muss_passwort_aendern BOOLEAN NOT NULL, PRIMARY KEY(user_id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON "user" (email)');
        $this->addSql('CREATE INDEX IDX_8D93D649D60322AC ON "user" (role_id)');
        $this->addSql('CREATE TABLE wunsch (wunsch_id SERIAL NOT NULL, schuljahr_id INT NOT NULL, lehrer_id INT NOT NULL, klasse_id INT NOT NULL, fach_id INT NOT NULL, stunden SMALLINT NOT NULL, nachricht TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(wunsch_id))');
        $this->addSql('CREATE INDEX IDX_1620745236D9555 ON wunsch (schuljahr_id)');
        $this->addSql('CREATE INDEX IDX_162074523302EA81 ON wunsch (lehrer_id)');
        $this->addSql('CREATE INDEX IDX_1620745234860711 ON wunsch (klasse_id)');
        $this->addSql('CREATE INDEX IDX_16207452FA2B40D ON wunsch (fach_id)');
        $this->addSql('COMMENT ON COLUMN wunsch.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE zuteilung (zuteilung_id SERIAL NOT NULL, schuljahr_id INT NOT NULL, klasse_id INT NOT NULL, fach_id INT NOT NULL, lehrer_id INT NOT NULL, wunsch_id INT DEFAULT NULL, zugeteilt_von INT NOT NULL, stunden SMALLINT NOT NULL, PRIMARY KEY(zuteilung_id))');
        $this->addSql('CREATE INDEX IDX_B86AED2E36D9555 ON zuteilung (schuljahr_id)');
        $this->addSql('CREATE INDEX IDX_B86AED2E34860711 ON zuteilung (klasse_id)');
        $this->addSql('CREATE INDEX IDX_B86AED2EFA2B40D ON zuteilung (fach_id)');
        $this->addSql('CREATE INDEX IDX_B86AED2E3302EA81 ON zuteilung (lehrer_id)');
        $this->addSql('CREATE INDEX IDX_B86AED2E7944A3C2 ON zuteilung (wunsch_id)');
        $this->addSql('CREATE INDEX IDX_B86AED2EAE646A74 ON zuteilung (zugeteilt_von)');
        $this->addSql('ALTER TABLE fach_verantwortlicher ADD CONSTRAINT FK_C3CB38B0FA2B40D FOREIGN KEY (fach_id) REFERENCES fach (fach_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE fach_verantwortlicher ADD CONSTRAINT FK_C3CB38B03302EA81 FOREIGN KEY (lehrer_id) REFERENCES lehrer (lehrer_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE fach_abteilung ADD CONSTRAINT FK_8D8DB7DDFA2B40D FOREIGN KEY (fach_id) REFERENCES fach (fach_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE fach_abteilung ADD CONSTRAINT FK_8D8DB7DDE862333F FOREIGN KEY (abteilung_id) REFERENCES abteilung (abteilung_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE fach_schulstufe ADD CONSTRAINT FK_6C762FEDFA2B40D FOREIGN KEY (fach_id) REFERENCES fach (fach_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE frist ADD CONSTRAINT FK_51A725836D9555 FOREIGN KEY (schuljahr_id) REFERENCES schuljahr (schuljahr_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE klasse ADD CONSTRAINT FK_63D43DFBE862333F FOREIGN KEY (abteilung_id) REFERENCES abteilung (abteilung_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE lehrer ADD CONSTRAINT FK_90407A9FA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (user_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE lehrer_kompetenz ADD CONSTRAINT FK_BE6E0EF13302EA81 FOREIGN KEY (lehrer_id) REFERENCES lehrer (lehrer_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE lehrer_kompetenz ADD CONSTRAINT FK_BE6E0EF15616717A FOREIGN KEY (kompetenz_id) REFERENCES kompetenz (kompetenz_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE otp_token ADD CONSTRAINT FK_C56CF99EA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (user_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "user" ADD CONSTRAINT FK_8D93D649D60322AC FOREIGN KEY (role_id) REFERENCES role (role_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE wunsch ADD CONSTRAINT FK_1620745236D9555 FOREIGN KEY (schuljahr_id) REFERENCES schuljahr (schuljahr_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE wunsch ADD CONSTRAINT FK_162074523302EA81 FOREIGN KEY (lehrer_id) REFERENCES lehrer (lehrer_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE wunsch ADD CONSTRAINT FK_1620745234860711 FOREIGN KEY (klasse_id) REFERENCES klasse (klasse_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE wunsch ADD CONSTRAINT FK_16207452FA2B40D FOREIGN KEY (fach_id) REFERENCES fach (fach_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2E36D9555 FOREIGN KEY (schuljahr_id) REFERENCES schuljahr (schuljahr_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2E34860711 FOREIGN KEY (klasse_id) REFERENCES klasse (klasse_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2EFA2B40D FOREIGN KEY (fach_id) REFERENCES fach (fach_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2E3302EA81 FOREIGN KEY (lehrer_id) REFERENCES lehrer (lehrer_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2E7944A3C2 FOREIGN KEY (wunsch_id) REFERENCES wunsch (wunsch_id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE zuteilung ADD CONSTRAINT FK_B86AED2EAE646A74 FOREIGN KEY (zugeteilt_von) REFERENCES "user" (user_id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE fach_verantwortlicher DROP CONSTRAINT FK_C3CB38B0FA2B40D');
        $this->addSql('ALTER TABLE fach_verantwortlicher DROP CONSTRAINT FK_C3CB38B03302EA81');
        $this->addSql('ALTER TABLE fach_abteilung DROP CONSTRAINT FK_8D8DB7DDFA2B40D');
        $this->addSql('ALTER TABLE fach_abteilung DROP CONSTRAINT FK_8D8DB7DDE862333F');
        $this->addSql('ALTER TABLE fach_schulstufe DROP CONSTRAINT FK_6C762FEDFA2B40D');
        $this->addSql('ALTER TABLE frist DROP CONSTRAINT FK_51A725836D9555');
        $this->addSql('ALTER TABLE klasse DROP CONSTRAINT FK_63D43DFBE862333F');
        $this->addSql('ALTER TABLE lehrer DROP CONSTRAINT FK_90407A9FA76ED395');
        $this->addSql('ALTER TABLE lehrer_kompetenz DROP CONSTRAINT FK_BE6E0EF13302EA81');
        $this->addSql('ALTER TABLE lehrer_kompetenz DROP CONSTRAINT FK_BE6E0EF15616717A');
        $this->addSql('ALTER TABLE otp_token DROP CONSTRAINT FK_C56CF99EA76ED395');
        $this->addSql('ALTER TABLE "user" DROP CONSTRAINT FK_8D93D649D60322AC');
        $this->addSql('ALTER TABLE wunsch DROP CONSTRAINT FK_1620745236D9555');
        $this->addSql('ALTER TABLE wunsch DROP CONSTRAINT FK_162074523302EA81');
        $this->addSql('ALTER TABLE wunsch DROP CONSTRAINT FK_1620745234860711');
        $this->addSql('ALTER TABLE wunsch DROP CONSTRAINT FK_16207452FA2B40D');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2E36D9555');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2E34860711');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2EFA2B40D');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2E3302EA81');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2E7944A3C2');
        $this->addSql('ALTER TABLE zuteilung DROP CONSTRAINT FK_B86AED2EAE646A74');
        $this->addSql('DROP TABLE abteilung');
        $this->addSql('DROP TABLE fach');
        $this->addSql('DROP TABLE fach_verantwortlicher');
        $this->addSql('DROP TABLE fach_abteilung');
        $this->addSql('DROP TABLE fach_schulstufe');
        $this->addSql('DROP TABLE frist');
        $this->addSql('DROP TABLE klasse');
        $this->addSql('DROP TABLE kompetenz');
        $this->addSql('DROP TABLE lehrer');
        $this->addSql('DROP TABLE lehrer_kompetenz');
        $this->addSql('DROP TABLE otp_token');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE schuljahr');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE wunsch');
        $this->addSql('DROP TABLE zuteilung');
    }
}
