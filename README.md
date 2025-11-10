# sample-php-azuregpt

htmlディレクトリ内の `.env.sample` をコピーして `.env` ファイルを作成し、内容を書き換えてください。

```
AZURE_URL=呼び出しURL
AZURE_API_KEY=APIキー
```

次に、dockerを使用して起動してください。

```bash
docker compose up
```

AZUREのURLとAPIキーが正しければ、http://localhost:8080 にブラウザでアクセスすると、Azure GPTからの応答が表示されます。
