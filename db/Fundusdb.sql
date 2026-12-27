-- 1) User
CREATE TABLE "User" (
    UserId      INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL   
    Firstname   VARCHAR(100) NOT NULL,
    Lastname    VARCHAR(100) NOT NULL
);

-- 2) Seller (1:1 zu User)
CREATE TABLE Seller (
    SellerId    INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    UserId      INT NOT NULL UNIQUE,
    CONSTRAINT fk_seller_user
        FOREIGN KEY (UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE
);

-- 3) Buyer (1:1 zu User)
CREATE TABLE Buyer (
    BuyerId     INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    UserId      INT NOT NULL UNIQUE,
    CONSTRAINT fk_buyer_user
        FOREIGN KEY (UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE
);

-- 4) Inserat
CREATE TABLE Inserat (
    ListingId     INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    SellerId      INT NOT NULL,
    BuyerId       INT,                      -- NULL, solange noch nicht verkauft
    category      VARCHAR(100) NOT NULL,
    condition     VARCHAR(100) NOT NULL,
    status        BOOLEAN NOT NULL DEFAULT TRUE,  -- TRUE = verfügbar, FALSE = nicht verfügbar
    title         VARCHAR(255) NOT NULL,
    description   VARCHAR(2000),
    price         MONEY NOT NULL,
    timeCreated   TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    timeExpired   TIMESTAMPTZ,
    timeModified  TIMESTAMPTZ,
    CONSTRAINT fk_inserat_seller
        FOREIGN KEY (SellerId) REFERENCES Seller(SellerId),
    CONSTRAINT fk_inserat_buyer
        FOREIGN KEY (BuyerId) REFERENCES Buyer(BuyerId)
);

-- 5) ConsentForms (User 1 : 0..1 ConsentForms, laut Diagramm)
CREATE TABLE ConsentForms (
    ConsentformId INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    UserId        INT NOT NULL UNIQUE,
    Version       VARCHAR(50) NOT NULL,
    Timegive      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT fk_consent_user
        FOREIGN KEY (UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE
);

-- 6) Block (User 1 : N Block)
CREATE TABLE Block (
    BlockedId       INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    UserId          INT NOT NULL,
    blocked_UserId  INT NOT NULL,
    timeBlocked     TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT fk_block_user
        FOREIGN KEY (UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE,
    CONSTRAINT fk_block_blocked_user
        FOREIGN KEY (blocked_UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE,
    CONSTRAINT chk_block_not_self CHECK (UserId <> blocked_UserId),
    CONSTRAINT uq_block_pair UNIQUE (UserId, blocked_UserId)
);

-- 7) Reports (User 1 : N Reports)
CREATE TABLE Reports (
    ReportId     INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    UserId       INT NOT NULL,
    TargetId     INT NOT NULL,
    reason       VARCHAR(1000) NOT NULL,
    state        VARCHAR(50) NOT NULL DEFAULT 'open',
    timeCreated  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT fk_reports_user
        FOREIGN KEY (UserId) REFERENCES "User"(UserId)
        ON DELETE CASCADE
);